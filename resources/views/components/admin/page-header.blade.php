@props([
    'title',
    'subtitle' => null,
    'icon' => 'fa-solid fa-layer-group',
    'tone' => 'emerald',
])

@php
    $tones = [
        'emerald' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
        'amber'   => 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
        'blue'    => 'bg-blue-500/10 text-blue-600 dark:text-blue-400',
        'purple'  => 'bg-purple-500/10 text-purple-600 dark:text-purple-400',
        'rose'    => 'bg-rose-500/10 text-rose-600 dark:text-rose-400',
    ];
    $iconClass = $tones[$tone] ?? $tones['emerald'];
@endphp

<div {{ $attributes->merge(['class' => 'card mb-5']) }}>
    <div class="card-body p-4 sm:p-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl {{ $iconClass }} flex items-center justify-center shrink-0 text-lg">
                    <i class="{{ $icon }}"></i>
                </div>
                <div class="min-w-0">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-tight">{{ $title }}</h2>
                    @if($subtitle)
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>

            @isset($actions)
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    {{ $actions }}
                </div>
            @endisset
        </div>

        {{ $slot }}
    </div>
</div>
