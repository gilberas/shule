@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-semibold uppercase tracking-wider text-[#4E5166] mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>
