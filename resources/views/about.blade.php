@extends('layouts.app')

@section('title', 'About Dulen | Build With Dulen')
@section('description', 'I\'m Dulen, an online fitness coach and the founder of Build With Dulen. Learn about my approach to training, strength and physique coaching.')

@section('og_title', 'About Dulen | Build With Dulen')
@section('og_description', 'Online fitness coaching built around discipline, precision and results that last. Meet Dulen, the coach behind Build With Dulen.')

@section('content')
    <section class="bg-white py-20 text-ink sm:py-28">
        <div class="mx-auto w-full max-w-6xl px-6 sm:px-8">
            <div class="grid items-center gap-14 lg:grid-cols-12 lg:gap-16">

                {{-- LEFT: Portrait photo --}}
                <div class="flex justify-center lg:col-span-5 lg:justify-start">
                    <div class="about-photo w-full max-w-[420px] lg:max-w-none">
                        <div class="aspect-[4/5] w-full overflow-hidden rounded-3xl border border-ink/10 bg-marble shadow-[0_8px_32px_rgba(17,17,17,0.08)]">
                            @php
                                $uploadedProfileUrl = \App\Http\Controllers\Admin\ProfileController::publicPhotoUrl();
                            @endphp
                            @if ($uploadedProfileUrl || file_exists(public_path('images/dulen.jpg')))
                                <img
                                    src="{{ $uploadedProfileUrl ?? asset('images/dulen.jpg') }}"
                                    alt="Dulen, founder and coach at Build With Dulen"
                                    width="819"
                                    height="1024"
                                    loading="eager"
                                    fetchpriority="high"
                                    class="h-full w-full object-cover object-top"
                                >
                            @else
                                {{-- TODO: Drop your portrait photo at public/images/dulen.jpg --}}
                                <div class="flex h-full flex-col items-center justify-center bg-marble px-8 text-center">
                                    <svg class="mb-4 h-10 w-10 text-stone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                    <p class="font-serif text-xl text-ink">Dulen</p>
                                    <p class="mt-1 text-xs tracking-[0.12em] text-stone uppercase">
                                        TODO: Add your photo at<br><code>public/images/dulen.jpg</code>
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- RIGHT: Biography --}}
                <div class="about-text lg:col-span-7">

                    {{-- Eyebrow --}}
                    <p class="text-xs font-bold tracking-[0.08em] uppercase" style="color:#8B6914;">BIOGRAPHY</p>

                    {{-- Large name heading --}}
                    <h1 class="font-serif font-bold uppercase leading-none tracking-tight text-ink mt-1"
                        style="font-size: clamp(2.8rem, 5.5vw, 5.5rem);">
                        DULEN<br>WEERASINGHA
                    </h1>

                    {{-- Origin story paragraph --}}
                    <p class="mt-6 max-w-[60ch] text-[1.1rem] leading-[1.75] text-stone">
                        {{-- TODO: Replace [X] with your number of years, and [describe starting point] with a phrase like "a skinny teenager chasing size" --}}
                        [X] years ago I began my fitness journey as [describe starting point]. What started as a search for confidence became a lifelong discipline. Physical change doesn't happen overnight, but chasing strength gave me something to work toward every single day — a goal I could see take shape from one session to the next. Today I coach others through two programmes, The Aesthetic Program and The Hourglass Aesthetic Program, built on the same patient, progressive approach that changed me.
                    </p>

                    {{-- Follow section --}}
                    <div class="mt-10">
                        <p class="text-xs font-bold tracking-[0.08em] text-ink uppercase">FOLLOW DULEN</p>

                        {{-- Social icon row --}}
                        <div class="mt-4 flex items-center gap-3">

                            {{-- Instagram --}}
                            <a href="https://www.instagram.com/d.ulen_?lqvp=MXNqNGVnZzZqaW56aw=="
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Follow Dulen on Instagram"
                               class="social-icon flex h-11 w-11 items-center justify-center rounded-full bg-ink text-white transition-all duration-200 hover:-translate-y-0.5">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke="white" stroke-width="2" fill="none"/>
                                    <circle cx="12" cy="12" r="4.5" stroke="white" stroke-width="2" fill="none"/>
                                    <circle cx="17.5" cy="6.5" r="1.2" fill="white"/>
                                </svg>
                            </a>

                        </div>{{-- /.social icons --}}
                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- Client Testimonials --}}
    @php
        $dbTestimonials = \App\Models\Testimonial::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($dbTestimonials->isNotEmpty()) {
            $testimonials = $dbTestimonials->map(fn ($t) => [
                'url' => $t->publicUrl(),
                'alt' => $t->alt_text ?: 'Client transformation',
                'width' => 1600,
                'height' => 900,
            ])->all();
        } else {
            $staticItems = [
                ['file' => 'testimonial-1.jpg', 'alt' => 'HGAP client transformation from 40kg to 60kg', 'width' => 1024, 'height' => 575],
                ['file' => 'testimonial-2.jpg', 'alt' => 'AP client transformation from 80kg to 67kg', 'width' => 1024, 'height' => 575],
            ];
            $testimonials = array_map(function ($item) {
                $fullPath = public_path('images/testimonials/' . $item['file']);
                $version = file_exists($fullPath) ? '?v=' . filemtime($fullPath) : '';

                return [
                    'url' => asset('images/testimonials/' . $item['file']) . $version,
                    'alt' => $item['alt'],
                    'width' => $item['width'],
                    'height' => $item['height'],
                ];
            }, $staticItems);
        }
    @endphp

    <section id="testimonials" class="border-t border-ink/10 bg-white py-20 text-ink sm:py-28" aria-labelledby="testimonials-heading">
        <div class="mx-auto w-full max-w-6xl px-6 sm:px-8">

            {{-- Section Header --}}
            <div class="mb-12 text-center">
                <p class="text-xs font-bold tracking-[0.08em] uppercase text-gold">CLIENT RESULTS</p>
                <h2 id="testimonials-heading" class="mt-2 font-serif text-4xl font-bold leading-tight tracking-tight text-ink sm:text-5xl">
                    Testimonials
                </h2>
            </div>

            {{-- 16:9 Landscape Grid (1 col mobile, 2 cols tablet/desktop) --}}
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                @foreach ($testimonials as $index => $testimonial)
                    <div
                        style="transition-delay: {{ $index * 80 }}ms;"
                        class="testimonial-card relative aspect-video w-full overflow-hidden rounded-2xl border border-ink/10 bg-marble shadow-[0_8px_32px_rgba(17,17,17,0.08)] hover:shadow-[0_14px_40px_rgba(17,17,17,0.12)]"
                    >
                        <img
                            src="{{ $testimonial['url'] }}"
                            alt="{{ $testimonial['alt'] }}"
                            width="{{ $testimonial['width'] }}"
                            height="{{ $testimonial['height'] }}"
                            loading="lazy"
                            class="h-full w-full object-cover"
                        >
                    </div>
                @endforeach
            </div>

            {{-- Disclaimer --}}
            <p class="mt-8 text-center text-xs text-stone">
                Individual results vary. Shared with client permission.
            </p>

        </div>
    </section>

    @push('scripts')
    <script>
    (function () {
        'use strict';

        var section = document.getElementById('testimonials');
        if (!section) return;

        var cards = Array.prototype.slice.call(section.querySelectorAll('.testimonial-card'));
        var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Scroll-in reveal
        if (reducedMotion || !('IntersectionObserver' in window)) {
            cards.forEach(function (card) {
                card.classList.add('is-visible');
                card.style.transitionDelay = '0ms';
            });
        } else {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var card = entry.target;
                        card.classList.add('is-visible');
                        // Clear stagger delay after entrance so hover feels instant
                        var delay = parseInt(card.style.transitionDelay, 10) || 0;
                        window.setTimeout(function () {
                            card.style.transitionDelay = '0ms';
                        }, delay + 550);
                        observer.unobserve(card);
                    }
                });
            }, { threshold: 0.12 });

            cards.forEach(function (card) { observer.observe(card); });
        }
    })();
    </script>
    @endpush
@endsection
