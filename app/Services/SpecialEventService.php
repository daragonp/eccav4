<?php

namespace App\Services;

use App\Models\SpecialEvent;
use App\Support\YouTube;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SpecialEventService
{
    public const CACHE_KEY_AD = 'special_events:active_ad:v1';
    public const CACHE_KEY_LIVE = 'special_events:live_now:v1';

    public function timezone(): string
    {
        return (string) config('app.timezone', 'America/Bogota');
    }

    public function forgetCache(): void
    {
        Cache::forget(self::CACHE_KEY_AD);
        Cache::forget(self::CACHE_KEY_LIVE);
    }

    /**
     * Expande todas las sesiones de un evento (o payload sin guardar) en intervalos [start, end).
     *
     * @param  array<string, mixed>|SpecialEvent  $source
     * @return array<int, array{date: string, start: Carbon, end: Carbon, topic: ?string, hosts: ?string}>
     */
    public function expandSessions(SpecialEvent|array $source): array
    {
        $tz = $this->timezone();
        $data = $source instanceof SpecialEvent ? [
            'schedule_mode' => $source->schedule_mode,
            'start_date' => $source->start_date?->format('Y-m-d'),
            'end_date' => $source->end_date?->format('Y-m-d'),
            'daily_start_time' => $source->daily_start_time,
            'daily_end_time' => $source->daily_end_time,
            'date_ranges' => $source->date_ranges,
            'custom_sessions' => $source->custom_sessions,
        ] : $source;

        $mode = (string) ($data['schedule_mode'] ?? 'daily_range');
        $startTimeStr = $this->normalizeTimeString((string) ($data['daily_start_time'] ?? '19:00:00'));
        $endTimeStr = $this->normalizeTimeString((string) ($data['daily_end_time'] ?? '20:00:00'));

        $sessions = [];

        if ($mode === 'custom_sessions') {
            $rawSessions = is_array($data['custom_sessions'] ?? null) ? $data['custom_sessions'] : [];
            foreach ($rawSessions as $row) {
                if (! is_array($row) || empty($row['date'])) {
                    continue;
                }
                $dateStr = (string) $row['date'];
                $sTime = $this->normalizeTimeString((string) ($row['start_time'] ?? $startTimeStr));
                $eTime = $this->normalizeTimeString((string) ($row['end_time'] ?? $endTimeStr));
                try {
                    $start = Carbon::parse($dateStr . ' ' . $sTime, $tz);
                    $end = Carbon::parse($dateStr . ' ' . $eTime, $tz);
                } catch (\Throwable) {
                    continue;
                }
                if ($end->lte($start)) {
                    $end->addDay();
                }
                $sessions[] = [
                    'date' => $start->format('Y-m-d'),
                    'start' => $start,
                    'end' => $end,
                    'topic' => isset($row['topic']) ? trim((string) $row['topic']) : null,
                    'hosts' => isset($row['hosts']) ? trim((string) $row['hosts']) : null,
                ];
            }

            usort($sessions, fn (array $a, array $b) => $a['start']->timestamp <=> $b['start']->timestamp);

            return $sessions;
        }

        if (empty($data['start_date'])) {
            return [];
        }

        try {
            $startDate = Carbon::parse((string) $data['start_date'], $tz)->startOfDay();
            $endDate = ! empty($data['end_date'])
                ? Carbon::parse((string) $data['end_date'], $tz)->startOfDay()
                : $startDate->copy();
        } catch (\Throwable) {
            return [];
        }

        if ($endDate->lt($startDate)) {
            $endDate = $startDate->copy();
        }

        if ($mode === 'single') {
            $start = Carbon::parse($startDate->format('Y-m-d') . ' ' . $startTimeStr, $tz);
            $end = Carbon::parse($endDate->format('Y-m-d') . ' ' . $endTimeStr, $tz);
            if ($end->lte($start)) {
                $end->addDay();
            }

            return [[
                'date' => $start->format('Y-m-d'),
                'start' => $start,
                'end' => $end,
                'topic' => null,
                'hosts' => null,
            ]];
        }

        // Modo daily_range: soporta uno o múltiples rangos de fechas con sus respectivos horarios
        $ranges = is_array($data['date_ranges'] ?? null) && count($data['date_ranges']) > 0
            ? $data['date_ranges']
            : [[
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'start_time' => $startTimeStr,
                'end_time' => $endTimeStr,
            ]];

        $totalDays = 0;
        foreach ($ranges as $range) {
            if (! is_array($range) || empty($range['start_date'])) {
                continue;
            }
            try {
                $rStart = Carbon::parse((string) $range['start_date'], $tz)->startOfDay();
                $rEnd = ! empty($range['end_date'])
                    ? Carbon::parse((string) $range['end_date'], $tz)->startOfDay()
                    : $rStart->copy();
            } catch (\Throwable) {
                continue;
            }
            if ($rEnd->lt($rStart)) {
                $rEnd = $rStart->copy();
            }

            $rStartTime = $this->normalizeTimeString((string) ($range['start_time'] ?? $startTimeStr));
            $rEndTime = $this->normalizeTimeString((string) ($range['end_time'] ?? $endTimeStr));

            $cursor = $rStart->copy();
            while ($cursor->lte($rEnd) && $totalDays < 366) {
                $dateStr = $cursor->format('Y-m-d');
                $start = Carbon::parse($dateStr . ' ' . $rStartTime, $tz);
                $end = Carbon::parse($dateStr . ' ' . $rEndTime, $tz);
                if ($end->lte($start)) {
                    $end->addDay();
                }
                $sessions[] = [
                    'date' => $dateStr,
                    'start' => $start,
                    'end' => $end,
                    'topic' => null,
                    'hosts' => null,
                ];
                $cursor->addDay();
                $totalDays++;
            }
        }

        usort($sessions, fn (array $a, array $b) => $a['start']->timestamp <=> $b['start']->timestamp);

        return $sessions;
    }

    /**
     * Verifica estrictamente si un evento propuesto se solapa con otro evento publicado existente.
     *
     * @param  array<string, mixed>  $candidateData
     * @return array{event: SpecialEvent, session_a: array, session_b: array}|null
     */
    public function findOverlappingEvent(array $candidateData, ?int $ignoreEventId = null): ?array
    {
        if (empty($candidateData['is_published'])) {
            return null;
        }

        $candidateSessions = $this->expandSessions($candidateData);
        if (empty($candidateSessions)) {
            return null;
        }

        $others = SpecialEvent::query()
            ->where('is_published', true)
            ->when($ignoreEventId, fn ($q) => $q->where('id', '!=', $ignoreEventId))
            ->get();

        foreach ($others as $other) {
            $otherSessions = $this->expandSessions($other);
            foreach ($candidateSessions as $a) {
                foreach ($otherSessions as $b) {
                    if ($a['start']->lt($b['end']) && $b['start']->lt($a['end'])) {
                        return [
                            'event' => $other,
                            'session_a' => $a,
                            'session_b' => $b,
                        ];
                    }
                }
            }
        }

        return null;
    }

    /**
     * Evalúa el estado operativo y publicitario completo de un evento en el instante dado.
     *
     * @return array<string, mixed>
     */
    public function evaluate(SpecialEvent $event, ?Carbon $now = null): array
    {
        $tz = $this->timezone();
        $now = ($now ?? now($tz))->copy()->timezone($tz);
        $sessions = $this->expandSessions($event);

        $firstSession = $sessions[0] ?? null;
        $lastSession = ! empty($sessions) ? $sessions[count($sessions) - 1] : null;
        $activeSession = null;
        $nextSession = null;
        $activeIndex = null;

        foreach ($sessions as $idx => $s) {
            if ($now->gte($s['start']) && $now->lt($s['end'])) {
                $activeSession = $s;
                $activeIndex = $idx + 1;
                break;
            }
            if ($nextSession === null && $s['start']->gt($now)) {
                $nextSession = $s;
            }
        }

        $isLive = false;
        $status = 'ended';
        $statusLabel = 'Finalizado';

        if (! $event->is_published || $event->live_override === 'paused') {
            $status = 'paused';
            $statusLabel = $event->is_published ? 'Pausado' : 'Borrador';
        } elseif ($event->live_override === 'force_live') {
            $isLive = true;
            $status = 'live';
            $statusLabel = 'EN VIVO AHORA';
        } elseif ($activeSession !== null) {
            $isLive = true;
            $status = 'live';
            $statusLabel = count($sessions) > 1
                ? "EN VIVO · Día {$activeIndex} de " . count($sessions)
                : 'EN VIVO AHORA';
        } elseif ($nextSession !== null) {
            $hadPastSessions = $firstSession !== null && $firstSession['start']->lt($now);
            $status = $hadPastSessions ? 'between_sessions' : 'upcoming';
            $statusLabel = $nextSession['start']->isSameDay($now)
                ? 'Hoy · ' . $nextSession['start']->format('g:i A')
                : 'Próximo: ' . $nextSession['start']->locale('es')->translatedFormat('d M · g:i A');
        }

        $adVisible = false;
        if ($event->is_published && $event->ad_enabled && $event->live_override !== 'paused') {
            $rule = (string) $event->ad_display_rule;
            if ($rule === 'only_live') {
                $adVisible = $isLive;
            } elseif ($rule === 'pre_and_live') {
                if ($firstSession !== null && $lastSession !== null) {
                    $windowStart = $firstSession['start']->copy()->subDays(max(0, (int) $event->ad_pre_days))->startOfDay();
                    $adVisible = $now->gte($windowStart) && $now->lte($lastSession['end']);
                }
            } elseif ($rule === 'custom_window') {
                $afterStart = ! $event->ad_start_at || $now->gte($event->ad_start_at->copy()->timezone($tz));
                $beforeEnd = ! $event->ad_end_at || $now->lte($event->ad_end_at->copy()->timezone($tz));
                $adVisible = $afterStart && $beforeEnd;
            } else {
                // always_while_published
                $adVisible = true;
            }
        }

        $hostsList = collect($event->hosts ?? [])
            ->filter(fn ($h) => is_array($h) && ! empty($h['name']))
            ->values()
            ->all();

        $youtubeId = ! empty($event->youtube_url) ? YouTube::extractId($event->youtube_url) : null;
        $youtubeEmbedUrl = $youtubeId ? "https://www.youtube-nocookie.com/embed/{$youtubeId}?rel=0" : null;

        $directLiveUrl = null;
        if (! empty($event->meet_url) && in_array($event->primary_medium, ['meet', 'hybrid'], true)) {
            $directLiveUrl = $event->meet_url;
        } elseif (! empty($event->youtube_url)) {
            $directLiveUrl = $event->youtube_url;
        } elseif (! empty($event->meet_url)) {
            $directLiveUrl = $event->meet_url;
        }

        return [
            'event' => $event,
            'sessions' => $sessions,
            'sessions_count' => count($sessions),
            'first_session' => $firstSession,
            'last_session' => $lastSession,
            'active_session' => $activeSession,
            'next_session' => $nextSession,
            'status' => $status,
            'status_label' => $statusLabel,
            'is_live' => $isLive,
            'ad_visible' => $adVisible,
            'hosts_list' => $hostsList,
            'youtube_embed_url' => $youtubeEmbedUrl,
            'direct_live_url' => $directLiveUrl,
            'schedule_summary' => $this->formatScheduleSummary($event, $sessions),
        ];
    }

    /**
     * Lista todos los eventos publicados evaluados, agrupados o listos para la web pública.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getPublicCatalog(?Carbon $now = null): Collection
    {
        if (! Schema::hasTable('special_events')) {
            return collect();
        }

        $events = SpecialEvent::query()
            ->where('is_published', true)
            ->orderByDesc('start_date')
            ->get();

        return $events->map(fn (SpecialEvent $event) => $this->evaluate($event, $now));
    }

    /**
     * Devuelve el único evento publicitario activo actualmente para mostrar cortinas / cinta responsive.
     *
     * @return array<string, mixed>|null
     */
    public function resolveActiveAd(): ?array
    {
        if (! Schema::hasTable('special_events')) {
            return null;
        }

        $activeId = Cache::remember(self::CACHE_KEY_AD, now()->addSeconds(45), function () {
            $candidates = SpecialEvent::query()
                ->where('is_published', true)
                ->where('ad_enabled', true)
                ->where('live_override', '!=', 'paused')
                ->orderBy('start_date')
                ->get();

            $evaluated = $candidates
                ->map(fn (SpecialEvent $event) => $this->evaluate($event))
                ->filter(fn (array $state) => ! empty($state['ad_visible']))
                ->values();

            if ($evaluated->isEmpty()) {
                return null;
            }

            // 1) Prioridad máxima si hay un evento EN VIVO ahora
            $live = $evaluated->firstWhere('is_live', true);
            if ($live) {
                return $live['event']->id;
            }

            // 2) Próximo evento más cercano en fecha
            $upcoming = $evaluated
                ->filter(fn (array $s) => $s['next_session'] !== null)
                ->sortBy(fn (array $s) => $s['next_session']['start']->timestamp)
                ->first();

            if ($upcoming) {
                return $upcoming['event']->id;
            }

            // 3) Fallback al evento activo más reciente
            return $evaluated->sortByDesc(fn (array $s) => $s['event']->id)->first()['event']->id;
        });

        if (! $activeId) {
            return null;
        }

        $event = SpecialEvent::query()->find($activeId);
        if (! $event) {
            return null;
        }

        $state = $this->evaluate($event);

        return $state['ad_visible'] ? $state : null;
    }

    /**
     * Devuelve el evento especial que está EN VIVO en este momento (si existe).
     *
     * @return array<string, mixed>|null
     */
    public function resolveLiveEvent(): ?array
    {
        if (! Schema::hasTable('special_events')) {
            return null;
        }

        $liveId = Cache::remember(self::CACHE_KEY_LIVE, now()->addSeconds(30), function () {
            $candidates = SpecialEvent::query()
                ->where('is_published', true)
                ->where('live_override', '!=', 'paused')
                ->orderByDesc('id')
                ->get();

            foreach ($candidates as $event) {
                $state = $this->evaluate($event);
                if (! empty($state['is_live'])) {
                    return $event->id;
                }
            }

            return null;
        });

        if (! $liveId) {
            return null;
        }

        $event = SpecialEvent::query()->where('is_published', true)->find($liveId);
        if (! $event) {
            return null;
        }

        $state = $this->evaluate($event);

        return ! empty($state['is_live']) ? $state : null;
    }

    public function formatScheduleSummary(SpecialEvent $event, array $sessions): string
    {
        if (empty($sessions)) {
            return 'Horario por confirmar';
        }

        $first = $sessions[0];
        $last = $sessions[count($sessions) - 1];
        $timeRange = $first['start']->format('g:i A') . ' – ' . $first['end']->format('g:i A');

        if ($event->schedule_mode === 'daily_range') {
            $ranges = is_array($event->date_ranges) ? $event->date_ranges : [];
            if (count($ranges) > 1) {
                $tz = $this->timezone();
                $labels = [];
                $times = [];
                foreach ($ranges as $r) {
                    if (empty($r['start_date'])) {
                        continue;
                    }
                    try {
                        $s = Carbon::parse((string) $r['start_date'], $tz);
                        $e = Carbon::parse((string) ($r['end_date'] ?? $r['start_date']), $tz);
                        $st = Carbon::parse('2026-01-01 ' . $this->normalizeTimeString((string) ($r['start_time'] ?? '19:00')), $tz)->format('g:i A');
                        $et = Carbon::parse('2026-01-01 ' . $this->normalizeTimeString((string) ($r['end_time'] ?? '20:00')), $tz)->format('g:i A');
                        $times[] = "{$st} – {$et}";
                        $labels[] = $s->isSameDay($e)
                            ? $s->locale('es')->translatedFormat('d M')
                            : ($s->month === $e->month
                                ? $s->format('d') . '–' . $e->locale('es')->translatedFormat('d M')
                                : $s->locale('es')->translatedFormat('d M') . ' – ' . $e->locale('es')->translatedFormat('d M'));
                    } catch (\Throwable) {
                    }
                }

                if (count($labels) === 2 && count(array_unique($times)) === 1) {
                    return "{$labels[0]} y {$labels[1]} · {$times[0]}";
                }
                if (count($labels) >= 2) {
                    $from = $first['start']->locale('es')->translatedFormat('d M');
                    $to = $last['start']->locale('es')->translatedFormat('d M Y');
                    return count($labels) . " rangos (" . count($sessions) . " días · {$from} – {$to})";
                }
            }

            if (! $first['start']->isSameDay($last['start'])) {
                $from = $first['start']->locale('es')->translatedFormat('d M');
                $to = $last['start']->locale('es')->translatedFormat('d M Y');
                return "Del {$from} al {$to} · {$timeRange}";
            }
        }

        if ($event->schedule_mode === 'custom_sessions' && count($sessions) > 1) {
            $from = $first['start']->locale('es')->translatedFormat('d M');
            $to = $last['start']->locale('es')->translatedFormat('d M Y');
            return count($sessions) . " sesiones ({$from} – {$to})";
        }

        return $first['start']->locale('es')->translatedFormat('d M Y') . " · {$timeRange}";
    }

    protected function normalizeTimeString(string $time): string
    {
        $trimmed = trim($time);
        if (preg_match('/^\d{2}:\d{2}$/', $trimmed) === 1) {
            return $trimmed . ':00';
        }
        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $trimmed) === 1) {
            return $trimmed;
        }

        return '19:00:00';
    }
}
