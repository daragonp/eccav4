@props([
    'placeholder' => 'Buscar...',
    'action' => url()->current(),
    'clearUrl' => url()->current(),
    'buttonLabel' => 'Buscar',
    'clearLabel' => 'Limpiar',
    'hasFilters' => false,
])

<form method="GET" action="{{ $action }}" {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row gap-2 mb-4']) }}>
    {{ $hidden ?? '' }}

    <div class="relative flex-1">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="{{ $placeholder }}"
            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 pl-10 pr-4 py-2 text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
        >
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <i class="fa-solid fa-magnifying-glass text-slate-400 text-sm"></i>
        </div>
    </div>

    {{ $filters ?? '' }}

    <button type="submit" class="btn btn-secondary px-4 shrink-0">
        {{ $buttonLabel }}
    </button>

    @if(request('search') || $hasFilters)
        <a href="{{ $clearUrl }}" class="btn btn-ghost shrink-0">
            {{ $clearLabel }}
        </a>
    @endif
</form>
