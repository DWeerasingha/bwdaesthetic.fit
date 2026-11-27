@props(['programme'])

@php
    $imagePath = ltrim($programme['image'], '/');
    $hasImage = file_exists(public_path($imagePath));
@endphp

<article class="flex flex-col overflow-hidden rounded-3xl border border-ink/10 bg-white shadow-[0_4px_24px_rgba(17,17,17,0.04)] transition-transform duration-200 hover:-translate-y-0.5">
    <div class="aspect-[4/5] w-full overflow-hidden bg-marble">
        @if ($hasImage)
            <img
                src="{{ asset($imagePath) }}"
                alt="{{ $programme['alt'] }}"
                width="800"
                height="1000"
                loading="lazy"
                class="h-full w-full object-cover"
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
    </div>

    <div class="flex flex-1 flex-col p-7 sm:p-9">
        <p class="text-xs tracking-[0.18em] text-stone uppercase">
            {{ $programme['audience'] }}
        </p>

        <h2 class="mt-2 font-serif text-3xl leading-tight text-ink sm:text-4xl">
            {{ $programme['title'] }}
        </h2>

        <p class="mt-4 text-sm font-medium text-ink">
            {{ $programme['intro'] }}
        </p>

        <ul class="mt-6 flex-1 space-y-4">
            @foreach ($programme['items'] as $item)
                <li class="flex items-center gap-3.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-marble text-ink">
                        <x-icon :name="$item['icon']" class="h-4 w-4" />
                    </span>
                    <span class="text-sm leading-relaxed text-ink/85">
                        {{ $item['text'] }}
                    </span>
                </li>
            @endforeach
        </ul>

        <div class="mt-8 pt-2">
            <x-button :href="route('join')" class="w-full rounded-lg">
                Join now
            </x-button>
        </div>
    </div>
</article>
