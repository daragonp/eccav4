@props([
    'active' => true,
    'activeLabel' => 'Activo',
    'inactiveLabel' => 'Inactivo',
])

@if($active)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300']) }}>
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
        {{ $activeLabel }}
    </span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400']) }}>
        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
        {{ $inactiveLabel }}
    </span>
@endif
