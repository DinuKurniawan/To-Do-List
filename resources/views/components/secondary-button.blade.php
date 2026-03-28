<button {{ $attributes->merge(['type' => 'button', 'class' => 'ui-btn inline-flex items-center px-4 py-2 bg-white border border-slate-300 text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-100 dark:hover:bg-slate-700']) }}>
    {{ $slot }}
</button>
