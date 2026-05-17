@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-brand-ebony dark:border-brand-bone text-start text-base font-bold text-brand-taupe dark:text-brand-bone bg-brand-bone/20 dark:bg-brand-taupe/30 focus:outline-none focus:text-brand-taupe dark:focus:text-brand-bone focus:bg-brand-bone/30 dark:focus:bg-brand-taupe/40 focus:border-brand-ebony dark:focus:border-brand-bone transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-500 dark:text-gray-400 hover:text-brand-ebony dark:hover:text-brand-bone hover:bg-brand-bone/10 dark:hover:bg-brand-taupe/10 hover:border-brand-beaver/40 dark:hover:border-brand-beaver/40 focus:outline-none focus:text-brand-ebony dark:focus:text-brand-bone focus:bg-brand-bone/10 dark:focus:bg-brand-taupe/10 focus:border-brand-beaver dark:focus:border-brand-beaver transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
