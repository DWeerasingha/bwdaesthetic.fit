@props([
    'programme',
    'eager' => false,
])

@php
    // Desktop (md+) image treatment — tweak these values as needed
    $desktopImageWidth = '72%';
    $desktopImageOpacity = '0.9';
    $desktopFadeStart = '55%';

    $imagePath = ltrim($programme['image'], '/');
    $hasImage = file_exists(public_path($imagePath));
    $mobileFocus = $programme['focus'] ?? '50% 50%';
@endphp

<article class="relative overflow-hidden rounded-md border border-ink/10 bg-white shadow-[0_4px_24px_rgba(17,17,17,0.04)] transition-transform duration-200 hover:-translate-y-0.5 md:aspect-video md:min-h-[560px]">
    <div
        style="--desktop-image-width: {{ $desktopImageWidth }}; --desktop-image-opacity: {{ $desktopImageOpacity }}; --desktop-fade-start: {{ $desktopFadeStart }};"
        class="relative aspect-[4/5] max-h-[460px] w-full overflow-hidden bg-marble md:absolute md:inset-y-0 md:left-0 md:right-auto md:aspect-auto md:h-full md:max-h-none md:w-[var(--desktop-image-width)] md:bg-transparent md:[mask-image:linear-gradient(to_right,black_0%,black_var(--desktop-fade-start),transparent_100%)] md:[-webkit-mask-image:linear-gradient(to_right,black_0%,black_var(--desktop-fade-start),transparent_100%)]"
    >
        @if ($hasImage)
            <img
                src="{{ asset($imagePath) }}"
                alt="{{ $programme['alt'] }}"
                width="1672"
                height="941"
                @if ($eager)
                    loading="eager"
                    fetchpriority="high"
                @else
                    loading="lazy"
                @endif
                style="--mobile-focus: {{ $mobileFocus }};"
                class="h-full w-full object-cover [object-position:var(--mobile-focus)] md:object-left md:opacity-[var(--desktop-image-opacity)]"
            >
        @else
            {{-- TODO: Add image at public/{{ $imagePath }} --}}
            <div
                class="flex h-full w-full flex-col items-center justify-center bg-marble px-8 text-center"
                role="img"
                aria-label="TODO: Image placeholder for {{ $programme['title'] }}"
            >
                <p class="font-serif text-xl text-ink">{{ $programme['title'] }}</p>
                <p class="mt-2 text-xs tracking-[0.12em] text-stone uppercase">
                    TODO: Add public/{{ $imagePath }}
                </p>
            </div>
        @endif

        {{-- Mobile bottom fade into white content --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-white via-white/70 to-transparent md:hidden"
        ></div>
    </div>

    <div class="relative z-10 bg-white p-6 pb-8 md:absolute md:top-8 md:right-[4%] md:w-[38%] md:bg-transparent md:p-0 lg:top-10">
        <h2 class="font-serif text-3xl leading-[1.06] text-ink md:text-4xl lg:text-[2.75rem]">
            {{ $programme['title'] }}
        </h2>

        <p class="mt-3 text-sm font-medium text-ink">
            {{ $programme['intro'] }}
        </p>

        <ul class="mt-4 space-y-2.5 md:mt-4 md:space-y-2">
            @foreach ($programme['items'] as $item)
                <li class="flex items-center gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-marble text-ink">
                        <x-icon :name="$item['icon']" class="h-4 w-4" />
                    </span>
                    <span class="text-sm leading-snug text-ink/90">
                        {{ $item['text'] }}
                    </span>
                </li>
            @endforeach
        </ul>

        <div class="mt-6 md:mt-5">
            <x-button
                href="{{ $programme['form_url'] }}"
                target="_blank"
                rel="noopener noreferrer"
                class="w-full rounded-md md:w-auto"
            >
                Submit the Form
            </x-button>

            <p class="mt-3 text-xs font-semibold leading-relaxed text-ink drop-shadow-[0_1px_3px_rgba(255,255,255,1)]">
                When a Training Slot is opened, I will contact you on WhatsApp.
            </p>
        </div>
    </div>
</article>
