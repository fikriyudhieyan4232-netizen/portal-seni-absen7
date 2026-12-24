@props(['exhibition'])

@php
    $classes = match ($exhibition->status) {
        \App\Models\Exhibition::STATUS_UPCOMING => 'bg-secondary-container text-on-secondary-container',
        \App\Models\Exhibition::STATUS_COMPLETED => 'bg-surface-container-high text-on-surface-variant border border-outline-variant',
        default => 'bg-surface-variant text-primary',
    };
@endphp

<span
    role="status"
    {{ $attributes->merge(['class' => 'inline-flex items-center px-gutter-md py-gutter-xs rounded-full text-label-sm whitespace-nowrap ' . $classes]) }}
>
    {{ $exhibition->status_label }}
</span>
