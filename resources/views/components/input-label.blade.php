@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-brand-textMuted']) }}>
    {{ $value ?? $slot }}
</label>
