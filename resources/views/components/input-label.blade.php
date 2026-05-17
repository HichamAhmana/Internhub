@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-[11px] uppercase tracking-widest text-brand-reseda mb-2']) }}>
    {{ $value ?? $slot }}
</label>
