<?php

namespace App\Http\Controllers;

use App\Models\UserBibleVerse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class UserBibleVerseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $verses = $request->user()
            ->bibleVerses()
            ->orderByDesc('updated_at')
            ->get();

        return response()->json([
            'verses' => $verses->map(fn (UserBibleVerse $v) => $this->serialize($v))->values(),
        ]);
    }

    public function upsert(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'book'          => ['required', 'string', 'max:64'],
            'chapter'       => ['required', 'integer', 'min:1', 'max:200'],
            'verse'         => ['required', 'integer', 'min:1', 'max:200'],
            'pretty_ref'    => ['nullable', 'string', 'max:120'],
            'verse_text'    => ['nullable', 'string', 'max:4000'],
            'color'         => ['nullable', Rule::in(array_keys(UserBibleVerse::COLORS))],
            'is_favorite'   => ['nullable', 'boolean'],
            'note'          => ['nullable', 'string', 'max:2000'],
            'study_dates'   => ['nullable', 'array', 'max:40'],
            'study_dates.*' => ['date_format:Y-m-d'],
        ]);

        $user = $request->user();
        $book = mb_strtolower(trim($validated['book']));
        $chapter = (int) $validated['chapter'];
        $verse = (int) $validated['verse'];

        $color = $validated['color'] ?? null;
        $isFavorite = (bool) ($validated['is_favorite'] ?? false);
        $note = trim((string) ($validated['note'] ?? ''));
        $studyDates = $this->normalizeDates($validated['study_dates'] ?? []);

        $existing = UserBibleVerse::where('user_id', $user->id)
            ->where('book', $book)
            ->where('chapter', $chapter)
            ->where('verse', $verse)
            ->first();

        if (! $existing && $studyDates === [] && ! $request->exists('study_dates')) {
            $studyDates = [Carbon::now('America/Bogota')->format('Y-m-d')];
        }

        if ($color === null && ! $isFavorite && $note === '' && $studyDates === []) {
            if ($existing) {
                $existing->delete();
            }

            return response()->json([
                'ok'      => true,
                'deleted' => true,
                'key'     => "{$book}-{$chapter}-{$verse}",
            ]);
        }

        $prettyRef = trim((string) ($validated['pretty_ref'] ?? ''));
        if ($prettyRef === '') {
            $prettyRef = $existing?->pretty_ref ?: (ucfirst($book) . " {$chapter}:{$verse}");
        }

        $record = UserBibleVerse::updateOrCreate(
            [
                'user_id' => $user->id,
                'book'    => $book,
                'chapter' => $chapter,
                'verse'   => $verse,
            ],
            [
                'pretty_ref'  => $prettyRef,
                'verse_text'  => $validated['verse_text'] ?? $existing?->verse_text,
                'color'       => $color,
                'is_favorite' => $isFavorite,
                'note'        => $note !== '' ? $note : null,
                'study_dates' => $studyDates !== [] ? $studyDates : null,
            ]
        );

        return response()->json([
            'ok'    => true,
            'verse' => $this->serialize($record),
        ]);
    }

    public function syncFromLocal(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'highlights' => ['nullable', 'array', 'max:500'],
        ]);

        $user = $request->user();
        $allowedColors = array_keys(UserBibleVerse::COLORS);

        foreach (($validated['highlights'] ?? []) as $key => $color) {
            if (! is_string($key) || ! is_string($color) || ! in_array($color, $allowedColors, true)) {
                continue;
            }
            if (! preg_match('/^([a-z0-9\-]+)-(\d+)-(\d+)$/i', $key, $m)) {
                continue;
            }

            $book = mb_strtolower($m[1]);
            $chapter = (int) $m[2];
            $verse = (int) $m[3];

            try {
                $existing = UserBibleVerse::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'book'    => $book,
                        'chapter' => $chapter,
                        'verse'   => $verse,
                    ],
                    [
                        'pretty_ref' => ucfirst(str_replace('-', ' ', $book)) . " {$chapter}:{$verse}",
                        'color'      => $color,
                    ]
                );

                if ($existing->color === null) {
                    $existing->forceFill(['color' => $color])->save();
                }
            } catch (\Illuminate\Database\UniqueConstraintViolationException) {
                // Petición concurrente de sincronización desde otra pestaña; ya quedó persistido.
            }
        }

        $all = $user->bibleVerses()->orderByDesc('updated_at')->get();

        return response()->json([
            'ok'     => true,
            'verses' => $all->map(fn (UserBibleVerse $v) => $this->serialize($v))->values(),
        ]);
    }

    public function destroy(Request $request, string $book, int $chapter, int $verse): JsonResponse
    {
        $deleted = $request->user()->bibleVerses()
            ->where('book', mb_strtolower($book))
            ->where('chapter', $chapter)
            ->where('verse', $verse)
            ->delete();

        return response()->json([
            'ok'      => true,
            'deleted' => $deleted > 0,
        ]);
    }

    public function savedPage(Request $request)
    {
        $colorFilter = trim((string) $request->query('color', ''));
        $onlyFavorites = $request->boolean('favorites');
        $onlyWithDates = $request->boolean('has_dates');
        $onlyWithColor = $request->boolean('has_color');
        $onlyWithNote = $request->boolean('has_note');
        $dateFilter = trim((string) $request->query('date', ''));
        $q = trim((string) $request->query('q', ''));
        $sort = trim((string) $request->query('sort', 'recent'));

        $query = $request->user()->bibleVerses();

        match ($sort) {
            'oldest' => $query->orderBy('updated_at'),
            'bible'  => $query->orderBy('book')->orderBy('chapter')->orderBy('verse'),
            'favorites_first' => $query->orderByDesc('is_favorite')->orderByDesc('updated_at'),
            default  => $query->orderByDesc('updated_at'),
        };

        if ($onlyFavorites) {
            $query->where('is_favorite', true);
        }

        if ($onlyWithDates) {
            $query->whereNotNull('study_dates')
                ->where('study_dates', '!=', '[]')
                ->where('study_dates', '!=', '');
        }

        if ($onlyWithColor) {
            $query->whereNotNull('color');
        }

        if ($onlyWithNote) {
            $query->whereNotNull('note')->where('note', '!=', '');
        }

        if (in_array($colorFilter, array_keys(UserBibleVerse::COLORS), true)) {
            $query->where('color', $colorFilter);
        }

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('pretty_ref', 'like', $like)
                    ->orWhere('verse_text', 'like', $like)
                    ->orWhere('note', 'like', $like);
            });
        }

        $allVerses = $query->get();

        if ($dateFilter !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFilter)) {
            $allVerses = $allVerses->filter(function (UserBibleVerse $v) use ($dateFilter) {
                return in_array($dateFilter, $v->study_dates ?? [], true);
            })->values();
        }

        $stats = [
            'total'     => $request->user()->bibleVerses()->count(),
            'favorites' => $request->user()->bibleVerses()->where('is_favorite', true)->count(),
            'withDates' => $request->user()->bibleVerses()->whereNotNull('study_dates')->where('study_dates', '!=', '[]')->count(),
            'withColor' => $request->user()->bibleVerses()->whereNotNull('color')->count(),
            'withNotes' => $request->user()->bibleVerses()->whereNotNull('note')->where('note', '!=', '')->count(),
        ];

        return view('public.account.verses', [
            'verses'        => $allVerses,
            'colors'        => UserBibleVerse::COLORS,
            'colorFilter'   => $colorFilter,
            'onlyFavorites' => $onlyFavorites,
            'onlyWithDates' => $onlyWithDates,
            'onlyWithColor' => $onlyWithColor,
            'onlyWithNote'  => $onlyWithNote,
            'dateFilter'    => $dateFilter,
            'q'             => $q,
            'sort'          => $sort,
            'stats'         => $stats,
        ]);
    }

    private function normalizeDates(array $dates): array
    {
        $clean = [];
        foreach ($dates as $d) {
            try {
                $clean[] = Carbon::createFromFormat('Y-m-d', (string) $d)->format('Y-m-d');
            } catch (\Throwable) {
            }
        }

        $clean = array_values(array_unique($clean));
        rsort($clean);

        return $clean;
    }

    private function serialize(UserBibleVerse $v): array
    {
        return [
            'id'          => $v->id,
            'key'         => $v->verse_key,
            'book'        => $v->book,
            'chapter'     => $v->chapter,
            'verse'       => $v->verse,
            'pretty_ref'  => $v->pretty_ref,
            'verse_text'  => $v->verse_text,
            'color'       => $v->color,
            'is_favorite' => (bool) $v->is_favorite,
            'note'        => $v->note,
            'study_dates' => $v->study_dates ?? [],
            'updated_at'  => $v->updated_at?->toIso8601String(),
        ];
    }
}
