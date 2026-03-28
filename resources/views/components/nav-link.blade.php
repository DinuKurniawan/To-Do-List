@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 rounded-xl bg-indigo-50 text-sm font-semibold leading-5 text-indigo-700 focus:outline-none transition duration-150 ease-in-out dark:bg-indigo-500/20 dark:text-indigo-200'
            : 'inline-flex items-center px-3 py-2 rounded-xl text-sm font-medium leading-5 text-slate-600 hover:text-slate-900 hover:bg-white/80 focus:outline-none transition duration-150 ease-in-out dark:text-slate-200 dark:hover:text-white dark:hover:bg-slate-800/70';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
