@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white text-brand-taupe border-brand-beaver/40 focus:border-brand-ebony focus:ring-1 focus:ring-brand-ebony rounded-xl shadow-sm font-medium py-3 px-4 text-sm transition']) }}>
