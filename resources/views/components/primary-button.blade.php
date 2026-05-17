<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-brand-ebony dark:bg-brand-bone border border-transparent rounded-lg font-bold text-xs text-white dark:text-brand-taupe uppercase tracking-widest hover:bg-brand-reseda dark:hover:bg-white focus:bg-brand-reseda dark:focus:bg-white active:bg-brand-taupe dark:active:bg-brand-bone/80 focus:outline-none focus:ring-2 focus:ring-brand-ebony focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
