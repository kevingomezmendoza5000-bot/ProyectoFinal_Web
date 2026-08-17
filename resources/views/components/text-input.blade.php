@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-brand-surface2 border-brand-border text-brand-text placeholder-brand-textMuted focus:border-brand-red focus:ring-brand-red rounded-md shadow-sm']) }}>
