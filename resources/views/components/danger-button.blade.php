<button {{ $attributes->merge(['type' => 'submit', 'class' => 'ui-btn inline-flex items-center px-4 py-2 bg-gradient-to-r from-rose-600 to-red-600 border border-transparent text-white shadow-md hover:from-rose-500 hover:to-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
