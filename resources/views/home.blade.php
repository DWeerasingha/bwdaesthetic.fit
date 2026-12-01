@extends('layouts.app')

@section('title', 'Build With Dulen — Online Fitness Coaching')
@section('description', 'Online fitness coaching with Dulen Weerasingha. Build strength and physique through The Aesthetic Program and The Hourglass Aesthetic Program.')

@section('content')
    {{-- Hero --}}
    <section
        data-hero
        class="relative flex min-h-[100svh] w-full flex-col overflow-x-hidden bg-white lg:block"
    >
        {{-- Statue background: top 55vh on mobile, left-anchored background fading right into white on desktop --}}
        <div class="relative h-[55vh] w-full shrink-0 overflow-hidden lg:absolute lg:inset-y-0 lg:left-0 lg:h-full lg:w-[70%]">
            <img
                src="{{ asset('images/programme-men.webp') }}"
                alt="Classical Greek statue holding a dumbbell beside a marble column"
                width="1672"
                height="941"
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
            href="#biography"
            aria-label="Scroll to next section"
            class="absolute bottom-5 left-1/2 z-10 inline-flex min-h-[44px] min-w-[44px] -translate-x-1/2 items-center justify-center text-stone transition-colors duration-200 hover:text-ink"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
            </svg>
        </a>
    </section>

    {{-- Biography (2nd section) --}}
    <section id="biography" class="bg-white pt-20 pb-10 text-ink sm:pt-28 sm:pb-12">
        <div class="mx-auto w-full max-w-6xl px-6 sm:px-8">
            <div class="grid items-center gap-14 lg:grid-cols-12 lg:gap-16">

                {{-- LEFT: Biography text --}}
                <div class="lg:col-span-7">
                    <p class="text-xs font-bold tracking-[0.08em] uppercase" style="color:#8B6914;">BIOGRAPHY</p>

                    <h2 class="font-serif font-bold uppercase leading-none tracking-tight text-ink mt-1"
                        style="font-size: clamp(2.8rem, 5.5vw, 5.5rem);">
                        DULEN<br>WEERASINGHA
                    </h2>

                    <p class="mt-6 max-w-[60ch] text-[1.1rem] leading-[1.75] text-stone">
                        {{-- TODO: Replace [X] with years, [describe starting point] with your own words --}}
                        [X] years ago I began my fitness journey as [describe starting point]. What started as a search for confidence became a lifelong discipline. Physical change doesn't happen overnight, but chasing strength gave me something to work toward every single day — a goal I could see take shape from one session to the next. Today I coach others through two programmes, The Aesthetic Program and The Hourglass Aesthetic Program, built on the same patient, progressive approach that changed me.
                    </p>

                    <div class="mt-10">
                        <p class="text-xs font-bold tracking-[0.08em] text-ink uppercase">FOLLOW DULEN</p>
                        <div class="mt-4 flex items-center gap-3">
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
                        </div>
                    </div>
                </div>

                {{-- RIGHT: Portrait photo --}}
                <div class="flex justify-center lg:col-span-5 lg:justify-end order-first lg:order-last">
                    <div class="w-full max-w-[420px] lg:max-w-none">
                        <div class="aspect-[4/5] w-full overflow-hidden rounded-3xl border border-ink/10 bg-marble shadow-[0_8px_32px_rgba(17,17,17,0.08)]">
                            @php
                                $uploadedProfileUrl = \App\Http\Controllers\Admin\ProfileController::publicPhotoUrl();
                            @endphp
                            @if ($uploadedProfileUrl || file_exists(public_path('images/dulen.jpg')))
                                <img
                                    src="{{ $uploadedProfileUrl ?? asset('images/dulen.jpg') }}"
                                    alt="Dulen Weerasingha, founder and coach at Build With Dulen"
                                    width="819"
                                    height="1024"
                                    loading="lazy"
                                    class="h-full w-full object-cover object-top"
                                >
                            @else
                                <div class="flex h-full flex-col items-center justify-center bg-marble px-8 text-center">
                                    <svg class="mb-4 h-10 w-10 text-stone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                    <p class="font-serif text-xl text-ink">Dulen</p>
                                    <p class="mt-1 text-xs tracking-[0.12em] text-stone uppercase">
                                        Add your photo at<br><code>public/images/dulen.jpg</code>
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- Six Pillars: Why Your Body Matters (3rd section) --}}
    <section id="six-pillars" class="bg-white pt-10 pb-20 sm:pt-12 sm:pb-28" aria-labelledby="pillars-heading">
        <div class="mx-auto w-full max-w-[1100px] px-6 sm:px-8">

            {{-- Section header --}}
            <div class="mb-10 text-center">
                <h2 id="pillars-heading" class="font-serif text-4xl font-bold leading-tight tracking-tight text-ink sm:text-5xl">
                    Why Your Body Matters
                </h2>
            </div>

            {{-- Toggles: Front / Back (always visible) + Men / Women (mobile only) --}}
            <div class="mb-12 flex flex-wrap items-center justify-center gap-3">
                {{-- Mobile Men / Women toggle --}}
                <div class="inline-flex lg:hidden" role="group" aria-label="Select figure">
                    <button
                        type="button"
                        id="pillars-btn-men"
                        data-pillars-gender="men"
                        aria-pressed="true"
                        class="pillars-gender-btn min-h-[44px] rounded-l-full border border-ink bg-ink px-6 py-2 text-sm font-medium tracking-[0.06em] text-white uppercase transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
                    >Men</button>
                    <button
                        type="button"
                        id="pillars-btn-women"
                        data-pillars-gender="women"
                        aria-pressed="false"
                        class="pillars-gender-btn min-h-[44px] rounded-r-full border border-l-0 border-ink bg-white px-6 py-2 text-sm font-medium tracking-[0.06em] text-ink uppercase transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
                    >Women</button>
                </div>

                {{-- Front / Back toggle --}}
                <div class="inline-flex" role="group" aria-label="Select view">
                    <button
                        type="button"
                        id="pillars-btn-front"
                        data-pillars-view="front"
                        aria-pressed="true"
                        class="pillars-view-btn min-h-[44px] rounded-l-full border border-ink bg-ink px-6 py-2 text-sm font-medium tracking-[0.06em] text-white uppercase transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
                    >Front</button>
                    <button
                        type="button"
                        id="pillars-btn-back"
                        data-pillars-view="back"
                        aria-pressed="false"
                        class="pillars-view-btn min-h-[44px] rounded-r-full border border-l-0 border-ink bg-white px-6 py-2 text-sm font-medium tracking-[0.06em] text-ink uppercase transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
                    >Behind</button>
                </div>
            </div>

            {{-- Two cards side by side on desktop, one at a time on mobile --}}
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">

                {{-- LEFT CARD: Men --}}
                <article
                    id="pillars-card-men"
                    class="pillars-card flex flex-col overflow-hidden rounded-[28px] border border-ink/10 bg-[#FAF9F6] shadow-[0_4px_20px_rgba(17,17,17,0.05),0_12px_40px_rgba(17,17,17,0.06)] hover:shadow-[0_8px_28px_rgba(17,17,17,0.08),0_20px_52px_rgba(17,17,17,0.09)]"
                >
                    <div class="relative aspect-[2/3] w-full overflow-hidden bg-[#FAF9F6]">
                        <span class="pointer-events-none absolute top-4 left-4 z-10 rounded-full bg-gold px-3.5 py-1 text-[11px] font-bold tracking-[0.12em] text-white uppercase shadow-sm">
                            MEN
                        </span>

                        <button
                            type="button"
                            data-lightbox-figure="men"
                            aria-label="Enlarge Men statue image to read labels"
                            class="relative block h-full w-full cursor-zoom-in text-left focus-visible:outline-2 focus-visible:outline-offset-[-4px] focus-visible:outline-ink lg:pointer-events-none lg:cursor-default"
                        >
                            <img
                                id="pillars-img-men-front"
                                src="{{ asset('images/body-man-front.png') }}"
                                alt="Marble statue of a man, front view, with labels for shoulders, arms, chest and core"
                                width="682"
                                height="1024"
                                loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover opacity-100 transition-opacity duration-300 motion-reduce:transition-none"
                            >
                            <img
                                id="pillars-img-men-back"
                                src="{{ asset('images/body-man-back.png') }}"
                                alt="Marble statue of a man, back view, with labels for back and legs"
                                width="682"
                                height="1024"
                                loading="lazy"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-300 motion-reduce:transition-none"
                            >
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-ink/10 bg-white px-6 py-4">
                        <h3 class="font-serif text-xl text-ink">The Aesthetic Program</h3>
                        <a
                            href="{{ route('programme') }}"
                            class="font-sans text-sm font-medium whitespace-nowrap text-ink underline decoration-gold decoration-2 underline-offset-4 transition-colors duration-150 hover:text-gold"
                        >
                            View programme <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                {{-- RIGHT CARD: Women --}}
                <article
                    id="pillars-card-women"
                    style="transition-delay: 100ms;"
                    class="pillars-card hidden flex-col overflow-hidden rounded-[28px] border border-ink/10 bg-[#FAF9F6] shadow-[0_4px_20px_rgba(17,17,17,0.05),0_12px_40px_rgba(17,17,17,0.06)] hover:shadow-[0_8px_28px_rgba(17,17,17,0.08),0_20px_52px_rgba(17,17,17,0.09)] lg:flex"
                >
                    <div class="relative aspect-[2/3] w-full overflow-hidden bg-[#FAF9F6]">
                        <span class="pointer-events-none absolute top-4 left-4 z-10 rounded-full bg-gold px-3.5 py-1 text-[11px] font-bold tracking-[0.12em] text-white uppercase shadow-sm">
                            WOMEN
                        </span>

                        <button
                            type="button"
                            data-lightbox-figure="women"
                            aria-label="Enlarge Women statue image to read labels"
                            class="relative block h-full w-full cursor-zoom-in text-left focus-visible:outline-2 focus-visible:outline-offset-[-4px] focus-visible:outline-ink lg:pointer-events-none lg:cursor-default"
                        >
                            <img
                                id="pillars-img-women-front"
                                src="{{ asset('images/body-woman-front.png') }}"
                                alt="Marble statue of a woman, front view, with labels for shoulders, arms, chest and core"
                                width="682"
                                height="1024"
                                loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover opacity-100 transition-opacity duration-300 motion-reduce:transition-none"
                            >
                            <img
                                id="pillars-img-women-back"
                                src="{{ asset('images/body-woman-back.png') }}"
                                alt="Marble statue of a woman, back view, with labels for back, glutes and legs"
                                width="682"
                                height="1024"
                                loading="lazy"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-300 motion-reduce:transition-none"
                            >
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-ink/10 bg-white px-6 py-4">
                        <h3 class="font-serif text-xl text-ink">The Hourglass Aesthetic Program</h3>
                        <a
                            href="{{ route('programme') }}"
                            class="font-sans text-sm font-medium whitespace-nowrap text-ink underline decoration-gold decoration-2 underline-offset-4 transition-colors duration-150 hover:text-gold"
                        >
                            View programme <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

            </div>

        </div>
    </section>

    {{-- Mobile Lightbox --}}
    <div
        id="pillars-lightbox"
        role="dialog"
        aria-modal="true"
        aria-label="Full-screen statue view"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-ink/90 p-4 backdrop-blur-sm"
    >
        <button
            type="button"
            id="pillars-lightbox-close"
            aria-label="Close full-screen image"
            class="fixed top-4 right-4 z-10 flex min-h-[44px] min-w-[44px] items-center justify-center rounded-full bg-white text-ink shadow-lg transition-colors duration-150 hover:bg-marble focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <img
            id="pillars-lightbox-img"
            src=""
            alt=""
            class="max-h-[90vh] max-w-full rounded-2xl object-contain shadow-2xl"
        >
    </div>

    @push('scripts')
    <script>
    (function () {
        'use strict';

        var section = document.getElementById('six-pillars');
        if (!section) return;

        var currentView = 'front';
        var currentGender = 'men';
        var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var viewButtons = Array.prototype.slice.call(section.querySelectorAll('.pillars-view-btn'));
        var genderButtons = Array.prototype.slice.call(section.querySelectorAll('.pillars-gender-btn'));
        var cardMen = document.getElementById('pillars-card-men');
        var cardWomen = document.getElementById('pillars-card-women');

        var images = {
            men: {
                front: document.getElementById('pillars-img-men-front'),
                back: document.getElementById('pillars-img-men-back')
            },
            women: {
                front: document.getElementById('pillars-img-women-front'),
                back: document.getElementById('pillars-img-women-back')
            }
        };

        function setToggleVisuals(buttons, activeAttr, activeValue) {
            buttons.forEach(function (btn) {
                var isActive = btn.getAttribute(activeAttr) === activeValue;
                btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                btn.classList.toggle('bg-ink', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('bg-white', !isActive);
                btn.classList.toggle('text-ink', !isActive);
            });
        }

        function setView(view) {
            if (view !== 'front' && view !== 'back') return;
            currentView = view;
            setToggleVisuals(viewButtons, 'data-pillars-view', view);

            ['men', 'women'].forEach(function (g) {
                var frontImg = images[g].front;
                var backImg = images[g].back;
                if (!frontImg || !backImg) return;

                if (view === 'front') {
                    frontImg.classList.remove('opacity-0', 'pointer-events-none');
                    frontImg.classList.add('opacity-100');
                    backImg.classList.remove('opacity-100');
                    backImg.classList.add('opacity-0', 'pointer-events-none');
                } else {
                    backImg.classList.remove('opacity-0', 'pointer-events-none');
                    backImg.classList.add('opacity-100');
                    frontImg.classList.remove('opacity-100');
                    frontImg.classList.add('opacity-0', 'pointer-events-none');
                }
            });
        }

        function setGender(gender) {
            if (gender !== 'men' && gender !== 'women') return;
            currentGender = gender;
            setToggleVisuals(genderButtons, 'data-pillars-gender', gender);

            if (cardMen && cardWomen) {
                if (gender === 'men') {
                    cardMen.classList.remove('hidden');
                    cardMen.classList.add('flex');
                    cardWomen.classList.add('hidden');
                    cardWomen.classList.remove('flex');
                } else {
                    cardWomen.classList.remove('hidden');
                    cardWomen.classList.add('flex');
                    cardMen.classList.add('hidden');
                    cardMen.classList.remove('flex');
                }
            }
        }

        function bindToggleGroup(buttons, attr, handler) {
            buttons.forEach(function (btn, index) {
                btn.addEventListener('click', function () {
                    handler(btn.getAttribute(attr));
                });
                btn.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                        e.preventDefault();
                        var nextIndex = (index + (e.key === 'ArrowRight' ? 1 : -1) + buttons.length) % buttons.length;
                        buttons[nextIndex].focus();
                        handler(buttons[nextIndex].getAttribute(attr));
                    } else if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        handler(btn.getAttribute(attr));
                    }
                });
            });
        }

        bindToggleGroup(viewButtons, 'data-pillars-view', setView);
        bindToggleGroup(genderButtons, 'data-pillars-gender', setGender);

        // Preload back images after page load
        window.addEventListener('load', function () {
            ['men', 'women'].forEach(function (g) {
                var backImg = images[g].back;
                if (backImg) {
                    var pre = new Image();
                    pre.src = backImg.src;
                }
            });
        });

        // Scroll-in stagger for cards
        var cards = [cardMen, cardWomen].filter(Boolean);
        if (reducedMotion || !('IntersectionObserver' in window)) {
            cards.forEach(function (c) { c.classList.add('is-visible'); });
        } else {
            var obs = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) {
                    cards.forEach(function (c) { c.classList.add('is-visible'); });
                    obs.disconnect();
                }
            }, { threshold: 0.12 });
            obs.observe(section);
        }

        // Mobile Lightbox
        var lightbox = document.getElementById('pillars-lightbox');
        var lightboxImg = document.getElementById('pillars-lightbox-img');
        var lightboxClose = document.getElementById('pillars-lightbox-close');
        var lastTrigger = null;

        function openLightbox(figure, triggerEl) {
            if (window.innerWidth >= 1024 || !lightbox || !lightboxImg) return;
            var activeImg = images[figure] && images[figure][currentView];
            if (!activeImg) return;

            lastTrigger = triggerEl || null;
            lightboxImg.src = activeImg.src;
            lightboxImg.alt = activeImg.alt;
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            document.body.style.overflow = 'hidden';
            if (lightboxClose) lightboxClose.focus();
        }

        function closeLightbox() {
            if (!lightbox || lightbox.classList.contains('hidden')) return;
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            document.body.style.overflow = '';
            if (lastTrigger) {
                lastTrigger.focus();
                lastTrigger = null;
            }
        }

        section.querySelectorAll('[data-lightbox-figure]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openLightbox(btn.getAttribute('data-lightbox-figure'), btn);
            });
        });

        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }
        if (lightbox) {
            lightbox.addEventListener('click', function (e) {
                if (e.target === lightbox) closeLightbox();
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeLightbox();
        });
    })();
    </script>
    @endpush
    {{-- /Six Pillars --}}
@endsection
