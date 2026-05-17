@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-brand-ebony text-sm font-bold leading-5 text-brand-taupe dark:text-brand-bone focus:outline-none focus:border-brand-ebony transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-brand-ebony dark:hover:text-brand-bone hover:border-brand-beaver/50 dark:hover:border-brand-beaver/50 focus:outline-none focus:text-brand-ebony focus:border-brand-beaver transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
