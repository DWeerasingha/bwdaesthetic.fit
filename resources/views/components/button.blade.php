@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'default',
    'type' => 'button',
])

@php
    $sizes = [
        'default' => 'px-7 py-3.5 text-sm',
        'lg' => 'px-11 py-3.5 text-sm tracking-[0.06em]',
    ];

    $baseClasses = 'inline-flex min-h-[44px] items-center justify-center font-medium tracking-wide transition-colors duration-200 ' . ($sizes[$size] ?? $sizes['default']);

    $variants = [
        'primary' => 'bg-ink text-white border border-ink hover:bg-ink/85',
        'secondary' => 'bg-transparent text-ink border border-ink/25 hover:border-ink',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
