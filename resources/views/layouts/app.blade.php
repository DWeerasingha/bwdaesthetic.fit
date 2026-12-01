<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $pageTitle = trim($__env->yieldContent('title', 'Build With Dulen — Online Fitness Coaching'));
        $pageDescription = trim($__env->yieldContent('description', 'Online fitness coaching by Dulen Weerasingha with The Aesthetic Program and The Hourglass Aesthetic Program.'));
        $ogTitle = trim($__env->yieldContent('og_title', $pageTitle));
        $ogDescription = trim($__env->yieldContent('og_description', $pageDescription));
        $ogType = trim($__env->yieldContent('og_type', 'website'));
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">

    {{-- Open Graph --}}
    <meta property="og:site_name" content="Build With Dulen">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white text-ink font-sans">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-ink focus:px-4 focus:py-2.5 focus:text-sm focus:font-medium focus:text-white"
    >
        Skip to main content
    </a>

    <x-nav />

    <main id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
        @yield('content')
    </main>

    <footer class="border-t border-ink/10 bg-white">
        <div class="mx-auto max-w-5xl px-6 py-12 sm:px-8 sm:py-16">
            <div class="flex flex-col gap-10 sm:flex-row sm:items-start sm:justify-between">

                {{-- LEFT: logo + disclaimer --}}
                <div class="space-y-3">
                    <a href="{{ route('home') }}" class="inline-flex items-center">
                        <img
                            src="{{ asset('images/bwd-logo.png') }}"
                            alt="Build With Dulen"
                            width="993"
                            height="475"
                            loading="lazy"
                            class="h-11 w-auto mix-blend-multiply sm:h-12"
                        >
                    </a>
                    <p class="max-w-sm text-xs leading-relaxed text-stone">
                        {{-- TODO: Replace with final legal/coaching disclaimer wording if needed. --}}
                        Online fitness coaching. Information shared here is for educational and training purposes and is not medical advice.
                    </p>
                </div>

                {{-- RIGHT: Aristotle quote — text left, image right --}}
                <figure class="footer-quote flex flex-row items-center gap-2 sm:max-w-[420px]">
                    <div class="max-w-[275px]">
                        <blockquote>
                            <p class="font-serif italic text-ink leading-[1.4] footer-quote__text">
                                We are what we repeatedly do. Excellence, then, is not an act, but a habit.
                            </p>
                        </blockquote>
                        <div class="mt-3 mb-2 h-px w-6 bg-gold" aria-hidden="true"></div>
                        <figcaption class="font-sans text-stone uppercase tracking-[0.12em] footer-quote__credit">
                            Will Durant, on Aristotle
                        </figcaption>
                    </div>
                    <img
                        src="{{ asset('images/aristotle.png') }}"
                        alt="Ink portrait of Aristotle"
                        width="192"
                        height="192"
                        loading="lazy"
                        class="w-20 h-20 sm:w-24 sm:h-24 flex-shrink-0 mix-blend-multiply select-none"
                    >
                </figure>

            </div>

            <div class="mt-10 border-t border-ink/10 pt-6 text-xs text-stone">
                &copy; {{ date('Y') }} Build With Dulen (BWD).
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
