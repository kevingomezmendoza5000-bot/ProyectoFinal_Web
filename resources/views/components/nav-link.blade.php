@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-brand-gold text-sm font-medium leading-5 text-brand-text focus:outline-none focus:border-brand-gold transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-brand-textMuted hover:text-brand-text hover:border-brand-borderStrong focus:outline-none focus:text-brand-text focus:border-brand-borderStrong transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
