<?php

namespace App\Http\Controllers;

use App\Models\SpecialEvent;
use App\Services\SpecialEventService;
use Illuminate\Http\Response;

class SpecialEventPublicController extends Controller
{
    public function index(SpecialEventService $service)
    {
        $catalog = $service->getPublicCatalog();

        $liveEvent = $catalog->firstWhere('is_live', true);

        $upcomingEvents = $catalog
            ->filter(fn (array $s) => in_array($s['status'], ['live', 'upcoming', 'between_sessions'], true))
            ->sortBy(fn (array $s) => $s['is_live'] ? 0 : ($s['next_session']['start']->timestamp ?? PHP_INT_MAX))
            ->values();

        $pastEvents = $catalog
            ->filter(fn (array $s) => $s['status'] === 'ended')
            ->values();

        return view('events.index', compact('liveEvent', 'upcomingEvents', 'pastEvents'));
    }

    public function show(string $slug, SpecialEventService $service)
    {
        $query = SpecialEvent::query()->where('slug', $slug);
        if (! auth()->check()) {
            $query->where('is_published', true);
        }
        $event = $query->firstOrFail();

        $state = $service->evaluate($event);

        return view('events.show', compact('state'));
    }

    public function calendar(string $slug, SpecialEventService $service): Response
    {
        $event = SpecialEvent::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $state = $service->evaluate($event);
        $targetSession = $state['active_session'] ?? $state['next_session'] ?? $state['first_session'];

        $dtStart = $targetSession ? $targetSession['start']->copy()->utc()->format('Ymd\THis\Z') : now()->utc()->format('Ymd\THis\Z');
        $dtEnd = $targetSession ? $targetSession['end']->copy()->utc()->format('Ymd\THis\Z') : now()->addHour()->utc()->format('Ymd\THis\Z');

        $summary = str_replace(["\r", "\n", ',', ';'], [' ', ' ', '\,', '\;'], $event->title);
        $desc = str_replace(["\r\n", "\r", "\n", ',', ';'], ['\n', '\n', '\n', '\,', '\;'], trim(($event->description ?? '') . "\n\nVer evento: " . route('events.show', $event->slug)));
        $loc = str_replace(["\r", "\n", ',', ';'], [' ', ' ', '\,', '\;'], $event->location_text ?: ($event->meet_url ?: url('/')));

        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//ECCA Tez Brillante//Eventos Especiales//ES',
            'CALSCALE:GREGORIAN',
            'BEGIN:VEVENT',
            'UID:event-' . $event->id . '@' . parse_url(url('/'), PHP_URL_HOST),
            'DTSTAMP:' . now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:' . $dtStart,
            'DTEND:' . $dtEnd,
            'SUMMARY:' . $summary,
            'DESCRIPTION:' . $desc,
            'LOCATION:' . $loc,
            'URL:' . route('events.show', $event->slug),
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $event->slug . '.ics"',
        ]);
    }

    public function trackClick(SpecialEvent $specialEvent)
    {
        if ($specialEvent->is_published) {
            $specialEvent->increment('ad_clicks');
        }

        return response()->json(['ok' => true]);
    }
}
