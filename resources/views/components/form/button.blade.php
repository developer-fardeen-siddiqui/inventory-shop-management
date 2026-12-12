@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'sm',
    'href' => null,
    'icon' => null,
    'label' => null,
])

@php
    $classes = collect([
        'btn',
        "btn-{$variant}",
        $size ? "btn-{$size}" : null,
    ])->filter()->implode(' ');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$classes]) }}>
        @if ($icon)
            <i class="bi {{ $icon }} me-1" aria-hidden="true"></i>
        @endif
        {{ $label ?? $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class([$classes]) }}>
        @if ($icon)
            <i class="bi {{ $icon }} me-1" aria-hidden="true"></i>
        @endif
        {{ $label ?? $slot }}
    </button>
@endif
