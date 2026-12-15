<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpecialEvent;
use App\Services\IndexNowService;
use App\Services\SpecialEventService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SpecialEventController extends Controller
{
    public function index(SpecialEventService $service)
    {
        $events = SpecialEvent::query()
            ->orderByDesc('is_published')
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (SpecialEvent $event) => $service->evaluate($event));

        $liveCount = $events->where('is_live', true)->count();
        $publishedCount = $events->filter(fn ($s) => $s['event']->is_published)->count();
        $totalClicks = $events->sum(fn ($s) => (int) $s['event']->ad_clicks);

        return view('admin.events.index', compact('events', 'liveCount', 'publishedCount', 'totalClicks'));
    }

    public function create()
    {
        $event = new SpecialEvent([
            'event_type' => 'culto_especial',
            'schedule_mode' => 'daily_range',
            'start_date' => now(config('app.timezone', 'America/Bogota'))->toDateString(),
            'end_date' => now(config('app.timezone', 'America/Bogota'))->toDateString(),
            'daily_start_time' => '19:00:00',
            'daily_end_time' => '20:00:00',
            'live_override' => 'auto',
            'primary_medium' => 'hybrid',
            'use_radio' => true,
            'meet_url' => SpecialEvent::DEFAULT_MEET_URL,
            'ad_enabled' => true,
            'ad_display_rule' => 'pre_and_live',
            'ad_pre_days' => 7,
            'ad_layout_mode' => 'curtains_and_ribbon',
            'ad_click_action' => 'event_page',
            'ad_badge_text' => 'EVENTO ESPECIAL',
            'ad_cta_text' => 'Ver evento',
            'is_published' => true,
            'hosts' => [
                ['name' => '', 'role' => 'Anfitrión'],
            ],
        ]);

        return view('admin.events.form', [
            'event' => $event,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request, SpecialEventService $service)
    {
        $validated = $this->validatePayload($request);
        $hosts = $this->extractHosts($request);
        $dateRanges = $this->extractDateRanges($request, $validated['schedule_mode'], $validated);
        $customSessions = $this->extractCustomSessions($request, $validated['schedule_mode']);

        $overlap = $this->checkOverlap($service, $validated, $dateRanges, $customSessions, null);
        if ($overlap) {
            return back()->withInput()->withErrors(['schedule_overlap' => $overlap]);
        }

        $event = new SpecialEvent();
        $this->fillEvent($event, $request, $validated, $hosts, $dateRanges, $customSessions);
        $event->slug = $this->generateUniqueSlug($validated['title']);
        $event->created_by = Auth::id();
        $event->save();

        $this->flushCaches($service, $event);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Evento especial "' . $event->title . '" creado correctamente.');
    }

    public function edit(SpecialEvent $specialEvent)
    {
        return view('admin.events.form', [
            'event' => $specialEvent,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, SpecialEvent $specialEvent, SpecialEventService $service)
    {
        $validated = $this->validatePayload($request);
        $hosts = $this->extractHosts($request);
        $dateRanges = $this->extractDateRanges($request, $validated['schedule_mode'], $validated);
        $customSessions = $this->extractCustomSessions($request, $validated['schedule_mode']);

        $overlap = $this->checkOverlap($service, $validated, $dateRanges, $customSessions, $specialEvent->id);
        if ($overlap) {
            return back()->withInput()->withErrors(['schedule_overlap' => $overlap]);
        }

        $this->fillEvent($specialEvent, $request, $validated, $hosts, $dateRanges, $customSessions);
        if (empty($specialEvent->slug)) {
            $specialEvent->slug = $this->generateUniqueSlug($validated['title'], $specialEvent->id);
        }
        $specialEvent->save();

        $this->flushCaches($service, $specialEvent);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Evento "' . $specialEvent->title . '" actualizado.');
    }

    public function toggle(Request $request, SpecialEvent $specialEvent, SpecialEventService $service)
    {
        $action = (string) $request->input('action');

        if ($action === 'live_override') {
            $mode = (string) $request->input('live_override', 'auto');
            if (! array_key_exists($mode, SpecialEvent::LIVE_OVERRIDES)) {
                return back()->withErrors(['event_toggle' => 'Modo de transmisión no válido.']);
            }
            $specialEvent->live_override = $mode;
            $specialEvent->save();
            $this->flushCaches($service, $specialEvent);

            return back()->with('success', 'Estado en vivo actualizado para "' . $specialEvent->title . '".');
        }

        if ($action === 'toggle_ad') {
            $specialEvent->ad_enabled = ! $specialEvent->ad_enabled;
            $specialEvent->save();
            $this->flushCaches($service, $specialEvent);

            return back()->with(
                'success',
                $specialEvent->ad_enabled
                    ? 'Cortinas/anuncio activados para "' . $specialEvent->title . '".'
                    : 'Cortinas/anuncio desactivados para "' . $specialEvent->title . '".'
            );
        }

        if ($action === 'toggle_publish') {
            $nextPublish = ! $specialEvent->is_published;
            if ($nextPublish) {
                $overlap = $service->findOverlappingEvent([
                    'is_published' => true,
                    'schedule_mode' => $specialEvent->schedule_mode,
                    'start_date' => $specialEvent->start_date?->format('Y-m-d'),
                    'end_date' => $specialEvent->end_date?->format('Y-m-d'),
                    'daily_start_time' => $specialEvent->daily_start_time,
                    'daily_end_time' => $specialEvent->daily_end_time,
                    'date_ranges' => $specialEvent->date_ranges,
                    'custom_sessions' => $specialEvent->custom_sessions,
                ], $specialEvent->id);

                if ($overlap) {
                    return back()->withErrors([
                        'schedule_overlap' => $this->formatOverlapError($overlap),
                    ]);
                }
            }

            $specialEvent->is_published = $nextPublish;
            $specialEvent->save();
            $this->flushCaches($service, $specialEvent);

            return back()->with(
                'success',
                $specialEvent->is_published
                    ? 'Evento "' . $specialEvent->title . '" publicado.'
                    : 'Evento "' . $specialEvent->title . '" pasado a borrador.'
            );
        }

        return back();
    }

    public function destroy(SpecialEvent $specialEvent, SpecialEventService $service)
    {
        $paths = array_filter([
            $specialEvent->flyer_image,
            $specialEvent->left_curtain_image,
            $specialEvent->right_curtain_image,
        ]);

        $title = $specialEvent->title;
        $specialEvent->delete();

        foreach ($paths as $relativePath) {
            $stillUsed = SpecialEvent::query()
                ->where('flyer_image', $relativePath)
                ->orWhere('left_curtain_image', $relativePath)
                ->orWhere('right_curtain_image', $relativePath)
                ->exists();

            if (! $stillUsed && Str::startsWith($relativePath, 'images/events/')) {
                $full = public_path($relativePath);
                if (is_file($full)) {
                    @unlink($full);
                }
            }
        }

        $this->flushCaches($service);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Evento "' . $title . '" eliminado.');
    }

    protected function validatePayload(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'event_type' => ['required', Rule::in(array_keys(SpecialEvent::EVENT_TYPES))],
            'description' => ['nullable', 'string', 'max:10000'],
            'schedule_mode' => ['required', Rule::in(array_keys(SpecialEvent::SCHEDULE_MODES))],
            'start_date' => ['required_if:schedule_mode,single', 'nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'daily_start_time' => ['required_if:schedule_mode,single', 'nullable', 'date_format:H:i'],
            'daily_end_time' => ['required_if:schedule_mode,single', 'nullable', 'date_format:H:i'],
            'range_start_dates' => ['nullable', 'array'],
            'range_start_dates.*' => ['nullable', 'date'],
            'range_end_dates' => ['nullable', 'array'],
            'range_end_dates.*' => ['nullable', 'date'],
            'range_start_times' => ['nullable', 'array'],
            'range_start_times.*' => ['nullable', 'date_format:H:i'],
            'range_end_times' => ['nullable', 'array'],
            'range_end_times.*' => ['nullable', 'date_format:H:i'],
            'live_override' => ['required', Rule::in(array_keys(SpecialEvent::LIVE_OVERRIDES))],
            'primary_medium' => ['required', Rule::in(array_keys(SpecialEvent::MEDIUMS))],
            'use_radio' => ['nullable', 'boolean'],
            'radio_note' => ['nullable', 'string', 'max:255'],
            'meet_url' => ['nullable', 'url', 'max:500'],
            'youtube_url' => ['nullable', 'url', 'max:500'],
            'facebook_url' => ['nullable', 'url', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'location_text' => ['nullable', 'string', 'max:255'],
            'recording_url' => ['nullable', 'url', 'max:500'],
            'flyer_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'left_curtain_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'right_curtain_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'remove_left_curtain' => ['nullable', 'boolean'],
            'remove_right_curtain' => ['nullable', 'boolean'],
            'ad_enabled' => ['nullable', 'boolean'],
            'ad_display_rule' => ['required', Rule::in(array_keys(SpecialEvent::AD_DISPLAY_RULES))],
            'ad_pre_days' => ['nullable', 'integer', 'min:0', 'max:90'],
            'ad_start_at' => ['nullable', 'date'],
            'ad_end_at' => ['nullable', 'date', 'after_or_equal:ad_start_at'],
            'ad_layout_mode' => ['required', Rule::in(array_keys(SpecialEvent::AD_LAYOUT_MODES))],
            'ad_click_action' => ['required', Rule::in(array_keys(SpecialEvent::AD_CLICK_ACTIONS))],
            'ad_badge_text' => ['nullable', 'string', 'max:60'],
            'ad_cta_text' => ['nullable', 'string', 'max:60'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'El título del evento es obligatorio.',
            'start_date.required_unless' => 'La fecha de inicio es obligatoria.',
            'end_date.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
            'daily_start_time.required_unless' => 'La hora de inicio es obligatoria.',
            'daily_end_time.required_unless' => 'La hora de fin es obligatoria.',
            'ad_end_at.after_or_equal' => 'El fin de la ventana publicitaria debe ser posterior al inicio.',
            'flyer_image.image' => 'El flyer principal debe ser una imagen válida (JPG, PNG o WebP).',
        ]);
    }

    protected function extractHosts(Request $request): array
    {
        $names = (array) $request->input('host_names', []);
        $roles = (array) $request->input('host_roles', []);
        $hosts = [];

        foreach ($names as $idx => $rawName) {
            $name = trim((string) $rawName);
            if ($name === '') {
                continue;
            }
            $role = trim((string) ($roles[$idx] ?? 'Anfitrión'));
            $hosts[] = [
                'name' => Str::limit($name, 120, ''),
                'role' => $role !== '' ? Str::limit($role, 80, '') : 'Anfitrión',
            ];
        }

        return $hosts;
    }

    protected function extractDateRanges(Request $request, string $mode, array $validated): array
    {
        if ($mode !== 'daily_range') {
            return [];
        }

        $starts = (array) $request->input('range_start_dates', []);
        $ends = (array) $request->input('range_end_dates', []);
        $startTimes = (array) $request->input('range_start_times', []);
        $endTimes = (array) $request->input('range_end_times', []);

        $ranges = [];
        foreach ($starts as $idx => $rawStart) {
            $sDate = trim((string) $rawStart);
            if ($sDate === '' || preg_match('/^\d{4}-\d{2}-\d{2}$/', $sDate) !== 1) {
                continue;
            }
            $eDate = trim((string) ($ends[$idx] ?? ''));
            if ($eDate === '' || preg_match('/^\d{4}-\d{2}-\d{2}$/', $eDate) !== 1) {
                $eDate = $sDate;
            }
            $sTime = trim((string) ($startTimes[$idx] ?? '19:00')) ?: '19:00';
            $eTime = trim((string) ($endTimes[$idx] ?? '20:00')) ?: '20:00';

            $ranges[] = [
                'start_date' => $sDate,
                'end_date' => $eDate,
                'start_time' => substr($sTime, 0, 5),
                'end_time' => substr($eTime, 0, 5),
            ];
        }

        if (empty($ranges) && ! empty($validated['start_date'])) {
            $ranges[] = [
                'start_date' => (string) $validated['start_date'],
                'end_date' => (string) ($validated['end_date'] ?? $validated['start_date']),
                'start_time' => substr((string) ($validated['daily_start_time'] ?? '19:00'), 0, 5),
                'end_time' => substr((string) ($validated['daily_end_time'] ?? '20:00'), 0, 5),
            ];
        }

        return $ranges;
    }

    protected function extractCustomSessions(Request $request, string $mode): array
    {
        if ($mode !== 'custom_sessions') {
            return [];
        }

        $dates = (array) $request->input('session_dates', []);
        $starts = (array) $request->input('session_starts', []);
        $ends = (array) $request->input('session_ends', []);
        $topics = (array) $request->input('session_topics', []);
        $sessions = [];

        foreach ($dates as $idx => $rawDate) {
            $date = trim((string) $rawDate);
            $start = trim((string) ($starts[$idx] ?? ''));
            $end = trim((string) ($ends[$idx] ?? ''));
            if ($date === '' || $start === '' || $end === '') {
                continue;
            }
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
                continue;
            }
            $sessions[] = [
                'date' => $date,
                'start_time' => $start,
                'end_time' => $end,
                'topic' => trim((string) ($topics[$idx] ?? '')),
            ];
        }

        return $sessions;
    }

    protected function checkOverlap(
        SpecialEventService $service,
        array $validated,
        array $dateRanges,
        array $customSessions,
        ?int $ignoreId
    ): ?string {
        if ($validated['schedule_mode'] === 'custom_sessions' && empty($customSessions)) {
            return 'Debes agregar al menos una sesión válida con fecha, hora de inicio y hora de fin.';
        }

        if ($validated['schedule_mode'] === 'daily_range') {
            if (empty($dateRanges)) {
                return 'Debes agregar al menos un rango de fechas válido con fecha de inicio, fin y horario.';
            }

            $totalDays = 0;
            foreach ($dateRanges as $idx => $range) {
                $s = Carbon::parse($range['start_date']);
                $e = Carbon::parse($range['end_date']);
                if ($e->lt($s)) {
                    return 'En el rango #' . ($idx + 1) . ', la fecha final debe ser igual o posterior a la fecha inicial.';
                }
                $totalDays += $s->diffInDays($e) + 1;
            }
            if ($totalDays > 366) {
                return 'La suma total de días entre todos los rangos no puede superar los 366 días.';
            }

            // Verificar que los rangos del mismo evento no se crucen entre sí
            $expandedSelf = $service->expandSessions([
                'schedule_mode' => 'daily_range',
                'start_date' => $dateRanges[0]['start_date'],
                'end_date' => $dateRanges[0]['end_date'],
                'daily_start_time' => $dateRanges[0]['start_time'],
                'daily_end_time' => $dateRanges[0]['end_time'],
                'date_ranges' => $dateRanges,
            ]);
            for ($i = 0, $n = count($expandedSelf); $i < $n; $i++) {
                for ($j = $i + 1; $j < $n; $j++) {
                    if ($expandedSelf[$i]['start']->lt($expandedSelf[$j]['end']) && $expandedSelf[$j]['start']->lt($expandedSelf[$i]['end'])) {
                        $conflictDay = $expandedSelf[$i]['start']->locale('es')->translatedFormat('d M Y g:i A');
                        return "Dos rangos dentro de este mismo evento se solapan el {$conflictDay}. Ajusta las fechas u horas para que no coincidan.";
                    }
                }
            }
        }

        $isPublished = request()->boolean('is_published');
        if (! $isPublished) {
            return null;
        }

        if ($validated['schedule_mode'] === 'daily_range') {
            $startDate = collect($dateRanges)->pluck('start_date')->min();
            $endDate = collect($dateRanges)->pluck('end_date')->max();
            $dailyStart = $dateRanges[0]['start_time'];
            $dailyEnd = $dateRanges[0]['end_time'];
        } else {
            $startDate = $validated['start_date'] ?? ($customSessions[0]['date'] ?? null);
            $endDate = $validated['end_date'] ?? ($customSessions[count($customSessions) - 1]['date'] ?? $startDate);
            $dailyStart = $validated['daily_start_time'] ?? '19:00';
            $dailyEnd = $validated['daily_end_time'] ?? '20:00';
        }

        $overlap = $service->findOverlappingEvent([
            'is_published' => true,
            'schedule_mode' => $validated['schedule_mode'],
            'start_date' => $startDate,
            'end_date' => $endDate,
            'daily_start_time' => $dailyStart,
            'daily_end_time' => $dailyEnd,
            'date_ranges' => $dateRanges,
            'custom_sessions' => $customSessions,
        ], $ignoreId);

        return $overlap ? $this->formatOverlapError($overlap) : null;
    }

    protected function formatOverlapError(array $overlap): string
    {
        /** @var SpecialEvent $other */
        $other = $overlap['event'];
        $start = $overlap['session_a']['start']->locale('es')->translatedFormat('d M Y g:i A');
        $end = $overlap['session_a']['end']->format('g:i A');

        return 'No pueden haber eventos solapados. Este horario coincide con "' . $other->title . '" (' . $start . ' – ' . $end . ').';
    }

    protected function fillEvent(
        SpecialEvent $event,
        Request $request,
        array $validated,
        array $hosts,
        array $dateRanges,
        array $customSessions
    ): void {
        if ($validated['schedule_mode'] === 'daily_range' && ! empty($dateRanges)) {
            $startDate = collect($dateRanges)->pluck('start_date')->min();
            $endDate = collect($dateRanges)->pluck('end_date')->max();
            $dailyStart = $dateRanges[0]['start_time'] . ':00';
            $dailyEnd = $dateRanges[0]['end_time'] . ':00';
        } else {
            $startDate = $validated['start_date'] ?? ($customSessions[0]['date'] ?? now()->toDateString());
            $endDate = $validated['end_date'] ?? ($validated['schedule_mode'] === 'custom_sessions'
                ? ($customSessions[count($customSessions) - 1]['date'] ?? $startDate)
                : $startDate);
            $dailyStart = ! empty($validated['daily_start_time']) ? $validated['daily_start_time'] . ':00' : '19:00:00';
            $dailyEnd = ! empty($validated['daily_end_time']) ? $validated['daily_end_time'] . ':00' : '20:00:00';
        }

        $event->title = $validated['title'];
        $event->subtitle = $validated['subtitle'] ?? null;
        $event->event_type = $validated['event_type'];
        $event->description = $validated['description'] ?? null;
        $event->hosts = $hosts;
        $event->schedule_mode = $validated['schedule_mode'];
        $event->start_date = $startDate;
        $event->end_date = $endDate;
        $event->daily_start_time = $dailyStart;
        $event->daily_end_time = $dailyEnd;
        $event->date_ranges = $dateRanges;
        $event->custom_sessions = $customSessions;
        $event->live_override = $validated['live_override'];
        $event->primary_medium = $validated['primary_medium'];
        $event->use_radio = $request->boolean('use_radio');
        $event->radio_note = $validated['radio_note'] ?? null;
        $event->meet_url = $validated['meet_url'] ?? null;
        $event->youtube_url = $validated['youtube_url'] ?? null;
        $event->facebook_url = $validated['facebook_url'] ?? null;
        $event->instagram_url = $validated['instagram_url'] ?? null;
        $event->location_text = $validated['location_text'] ?? null;
        $event->recording_url = $validated['recording_url'] ?? null;

        if ($request->hasFile('flyer_image')) {
            $event->flyer_image = $this->storeEventImage($request->file('flyer_image'), $event->flyer_image, 'flyer');
        }
        if ($request->boolean('remove_left_curtain') && ! $request->hasFile('left_curtain_image')) {
            $this->deleteEventImageIfUnused($event->left_curtain_image, $event->id);
            $event->left_curtain_image = null;
        } elseif ($request->hasFile('left_curtain_image')) {
            $event->left_curtain_image = $this->storeEventImage($request->file('left_curtain_image'), $event->left_curtain_image, 'left');
        }

        if ($request->boolean('remove_right_curtain') && ! $request->hasFile('right_curtain_image')) {
            $this->deleteEventImageIfUnused($event->right_curtain_image, $event->id);
            $event->right_curtain_image = null;
        } elseif ($request->hasFile('right_curtain_image')) {
            $event->right_curtain_image = $this->storeEventImage($request->file('right_curtain_image'), $event->right_curtain_image, 'right');
        }

        $event->ad_enabled = $request->boolean('ad_enabled');
        $event->ad_display_rule = $validated['ad_display_rule'];
        $event->ad_pre_days = (int) ($validated['ad_pre_days'] ?? 7);
        $event->ad_start_at = ! empty($validated['ad_start_at']) ? Carbon::parse($validated['ad_start_at'], config('app.timezone', 'America/Bogota')) : null;
        $event->ad_end_at = ! empty($validated['ad_end_at']) ? Carbon::parse($validated['ad_end_at'], config('app.timezone', 'America/Bogota')) : null;
        $event->ad_layout_mode = $validated['ad_layout_mode'];
        $event->ad_click_action = $validated['ad_click_action'];
        $event->ad_badge_text = trim((string) ($validated['ad_badge_text'] ?? '')) ?: 'EVENTO ESPECIAL';
        $event->ad_cta_text = trim((string) ($validated['ad_cta_text'] ?? '')) ?: 'Ver evento';
        $event->is_published = $request->boolean('is_published');
    }

    protected function storeEventImage($file, ?string $oldPath, string $prefix): string
    {
        $dir = public_path('images/events');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = $prefix . '-' . now()->format('YmdHis') . '-' . Str::random(6) . '.' . $ext;
        $file->move($dir, $filename);

        if ($oldPath && Str::startsWith($oldPath, 'images/events/') && $oldPath !== 'images/events/navidad-guerra-espiritual-2026.jpg') {
            $oldFull = public_path($oldPath);
            if (is_file($oldFull)) {
                @unlink($oldFull);
            }
        }

        return 'images/events/' . $filename;
    }

    protected function deleteEventImageIfUnused(?string $path, ?int $currentId): void
    {
        if (! $path || ! Str::startsWith($path, 'images/events/') || $path === 'images/events/navidad-guerra-espiritual-2026.jpg') {
            return;
        }

        $usedElsewhere = SpecialEvent::query()
            ->when($currentId, fn ($q) => $q->where('id', '!=', $currentId))
            ->where(function ($q) use ($path) {
                $q->where('flyer_image', $path)
                    ->orWhere('left_curtain_image', $path)
                    ->orWhere('right_curtain_image', $path);
            })
            ->exists();

        if (! $usedElsewhere) {
            $full = public_path($path);
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }

    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'evento-especial';
        $slug = $base;
        $counter = 2;

        while (
            SpecialEvent::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    protected function flushCaches(SpecialEventService $service, ?SpecialEvent $event = null): void
    {
        $service->forgetCache();
        Cache::forget('sitemap.xml.v2:' . md5(rtrim(url('/'), '/')));
        if ($event && $event->is_published && ! empty($event->slug)) {
            try {
                app(IndexNowService::class)->submitUrls(['/eventos', '/eventos/' . $event->slug]);
            } catch (\Throwable) {
                // No bloquear el guardado administrativo si IndexNow falla
            }
        }
    }
}
