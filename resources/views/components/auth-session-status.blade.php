@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-brand-gold']) }}>
        {{ $status }}
    </div>
@endif
