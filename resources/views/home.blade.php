@extends('layouts.app')

@section('title', 'Build With Dulen — Online Fitness Coaching')
@section('description', 'TODO: Honest one-on-one online fitness coaching with Dulen. Steady strength in body and mind.')

@section('content')
    {{-- Hero --}}
    <section
        data-hero
        class="relative flex min-h-[100svh] w-full flex-col overflow-x-hidden bg-white lg:block"
    >
        {{-- Statue background: top 55vh on mobile, left-anchored background fading right into white on desktop --}}
        <div class="relative h-[55vh] w-full shrink-0 overflow-hidden lg:absolute lg:inset-y-0 lg:left-0 lg:h-full lg:w-[70%]">
            <img
                src="{{ asset('images/statue-hero.webp') }}"
                alt="Classical Greek statue holding a dumbbell beside a marble column"
                width="1024"
                height="576"
                loading="eager"
                fetchpriority="high"
                class="h-full w-full object-cover object-[32%_top] lg:object-left"
            >

            {{-- Mobile bottom fade into white --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-white via-white/60 to-transparent lg:hidden"
            ></div>

            {{-- Desktop right-edge fade into clean white space --}}
            <div
                aria-hidden="true"
                class="pointer-events-none hidden lg:block lg:absolute lg:inset-y-0 lg:right-0 lg:w-3/5 lg:bg-gradient-to-r lg:from-transparent lg:via-white/75 lg:to-white"
            ></div>
        </div>

        {{-- Foreground content --}}
        <div class="relative z-10 mx-auto flex w-full max-w-6xl flex-1 flex-col justify-start px-6 pt-6 pb-20 sm:px-10 lg:min-h-[100svh] lg:flex-row lg:items-center lg:justify-end lg:py-24">
            <div class="w-full max-w-xl text-left lg:w-[46%] lg:pl-8">
                <h1 class="hero-fade-in font-serif text-5xl leading-[1.02] tracking-tight text-ink sm:text-6xl lg:text-7xl">
                    The Aesthetic Program
                </h1>

                <div class="mt-8">
                    <x-button :href="route('programme')" size="lg" class="rounded-lg">
                        Join now
                    </x-button>
                </div>
            </div>
        </div>

        {{-- Scroll-down chevron --}}
        <a
            href="#belief"
            aria-label="Scroll to next section"
            class="absolute bottom-5 left-1/2 z-10 inline-flex min-h-[44px] min-w-[44px] -translate-x-1/2 items-center justify-center text-stone transition-colors duration-200 hover:text-ink"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
            </svg>
        </a>
    </section>

    {{-- Belief --}}
    <x-section id="belief" surface="marble" spacing="breathe" aria-labelledby="belief-heading">
        <div class="mx-auto max-w-2xl space-y-6 text-center">
            <h2 id="belief-heading" class="text-xs font-sans tracking-[0.2em] text-stone uppercase">
                Belief
            </h2>

            {{-- TODO: Replace placeholder belief lines --}}
            <div class="space-y-4 font-serif text-2xl leading-snug text-ink sm:text-3xl">
                <p>TODO: I train the body to carry weight with quiet composure.</p>
                <p>TODO: I believe a steady mind is built in the same repetitions.</p>
            </div>
        </div>
    </x-section>

    {{-- How it works --}}
    <x-section surface="white" aria-labelledby="how-it-works-heading">
        <div class="space-y-12">
            <div class="space-y-3">
                <p class="text-xs tracking-[0.2em] text-stone uppercase">Process</p>
                <h2 id="how-it-works-heading" class="font-serif text-3xl text-ink sm:text-4xl">
                    How it works
                </h2>
            </div>

            <ol class="grid gap-10 border-t border-ink/10 pt-10 md:grid-cols-3 md:gap-12">
                <li class="space-y-3">
                    <span class="block text-xs tracking-[0.2em] text-stone">01</span>
                    <h3 class="font-serif text-2xl text-ink">Pay</h3>
                    {{-- TODO: Replace placeholder step description --}}
                    <p class="text-sm leading-relaxed text-stone">
                        TODO: Reserve your coaching place through the checkout link to get started.
                    </p>
                </li>

                <li class="space-y-3">
                    <span class="block text-xs tracking-[0.2em] text-stone">02</span>
                    <h3 class="font-serif text-2xl text-ink">Fill the form</h3>
                    {{-- TODO: Replace placeholder step description --}}
                    <p class="text-sm leading-relaxed text-stone">
                        TODO: Tell me about your training background, schedule, equipment, and where you are starting from.
                    </p>
                </li>

                <li class="space-y-3">
                    <span class="block text-xs tracking-[0.2em] text-stone">03</span>
                    <h3 class="font-serif text-2xl text-ink">Book a call</h3>
                    {{-- TODO: Replace placeholder step description --}}
                    <p class="text-sm leading-relaxed text-stone">
                        TODO: Choose a time for us to speak one-on-one so I can build your plan around real life.
                    </p>
                </li>
            </ol>

            <div>
                <x-button :href="route('join')" variant="secondary">
                    How to join
                </x-button>
            </div>
        </div>
    </x-section>

    {{-- My story teaser --}}
    <x-section surface="marble" aria-labelledby="story-heading">
        <div class="max-w-2xl space-y-6">
            <h2 id="story-heading" class="font-serif text-3xl text-ink sm:text-4xl">
                My story
            </h2>

            {{-- TODO: Replace placeholder story teaser --}}
            <p class="text-base leading-relaxed text-ink/85 sm:text-lg">
                TODO: I did not start training to chase extremes—I needed something honest I could return to every week. Over the years, lifting taught me that patience, restraint, and self-respect matter more than loud promises. Today I coach one-on-one so you have clear structure and someone in your corner while you do the work.
            </p>

            <div>
                <a
                    href="{{ route('about') }}"
                    class="inline-flex items-center gap-2 text-sm font-medium tracking-wide text-ink underline decoration-ink/30 underline-offset-8 transition-colors duration-200 hover:decoration-ink"
                >
                    Read more about me
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </x-section>
@endsection
