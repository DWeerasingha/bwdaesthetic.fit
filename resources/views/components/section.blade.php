@props([
    'surface' => 'white',
    'spacing' => 'default',
    'id' => null,
])

@php
    $surfaces = [
        'white' => 'bg-white text-ink',
        'marble' => 'bg-marble text-ink',
    ];

    $spacings = [
        'default' => 'py-20 sm:py-28',
        'hero' => 'pt-12 pb-20 sm:pt-20 sm:pb-28',
        'breathe' => 'py-24 sm:py-36',
    ];

    $sectionClasses = ($surfaces[$surface] ?? $surfaces['white']) . ' ' . ($spacings[$spacing] ?? $spacings['default']);
@endphp

<section @if ($id) id="{{ $id }}" @endif {{ $attributes->merge(['class' => $sectionClasses]) }}>
    <div class="mx-auto w-full max-w-5xl px-6 sm:px-8">
        {{ $slot }}
    </div>
</section>
