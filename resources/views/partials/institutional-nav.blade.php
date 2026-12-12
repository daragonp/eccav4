@php
    $instLinks = [
        ['path' => 'mision',      'url' => url('mision'),      'icon' => 'fa-compass',        'label' => 'Misión'],
        ['path' => 'objetivos',   'url' => url('objetivos'),   'icon' => 'fa-bullseye',       'label' => 'Objetivos'],
        ['path' => 'declaracion', 'url' => url('declaracion'), 'icon' => 'fa-scroll',         'label' => 'Declaración de fe'],
        ['path' => 'meta',        'url' => url('meta'),        'icon' => 'fa-flag-checkered', 'label' => 'Meta'],
        ['path' => 'mensajero',   'url' => url('mensajero'),   'icon' => 'fa-bolt',           'label' => 'Mensajero veloz'],
        ['path' => 'herencia',    'url' => url('herencia'),    'icon' => 'fa-seedling',       'label' => 'Herencia'],
    ];
@endphp

<nav aria-label="Explorar identidad E.C.C.A" class="pt-4">
    <div class="rounded-2xl bg-slate-50 dark:bg-gray-800/70 border border-slate-200/80 dark:border-gray-700/70 p-4 sm:p-5">
        <div class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">
            Conoce más sobre Emancipación Cristiana Afro
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach ($instLinks as $link)
                @php $isCurrent = request()->is($link['path']); @endphp
                <a href="{{ $link['url'] }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition {{ $isCurrent ? 'bg-[#2a3d1f] text-white dark:bg-[#8aa446] dark:text-slate-950 shadow-xs' : 'bg-white dark:bg-gray-900 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-gray-700 hover:border-emerald-400 dark:hover:border-emerald-500' }}">
                    <i class="fa-solid {{ $link['icon'] }} text-xs {{ $isCurrent ? '' : 'text-emerald-600 dark:text-emerald-400' }}"></i>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</nav>
