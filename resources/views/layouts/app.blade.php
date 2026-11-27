<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $pageTitle = trim($__env->yieldContent('title', 'Build With Dulen — Online Fitness Coaching'));
        $pageDescription = trim($__env->yieldContent('description', 'TODO: Online fitness coaching by Dulen — steady strength in body and mind.'));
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
            <div class="flex flex-col gap-8 sm:flex-row sm:items-start sm:justify-between">
                <div class="space-y-2">
                    <p class="font-serif text-xl text-ink">Build With Dulen</p>
                    <p class="max-w-sm text-xs leading-relaxed text-stone">
                        {{-- TODO: Replace with final legal/coaching disclaimer wording if needed. --}}
                        Online fitness coaching. Information shared here is for educational and training purposes and is not medical advice.
                    </p>
                </div>

                <nav aria-label="Footer" class="flex flex-wrap gap-x-6 gap-y-3 text-sm text-stone">
                    <a href="{{ route('privacy') }}" class="transition-colors duration-200 hover:text-ink">Privacy</a>
                    <a href="{{ route('terms') }}" class="transition-colors duration-200 hover:text-ink">Terms</a>
                    <a href="{{ route('not-medical-advice') }}" class="transition-colors duration-200 hover:text-ink">Not medical advice</a>
                    {{-- TODO: Replace with real Instagram profile URL --}}
                    <a href="#todo-instagram" class="transition-colors duration-200 hover:text-ink" title="TODO: Add Instagram URL">Instagram (TODO)</a>
                    {{-- TODO: Replace with real WhatsApp contact URL --}}
                    <a href="#todo-whatsapp" class="transition-colors duration-200 hover:text-ink" title="TODO: Add WhatsApp URL">WhatsApp (TODO)</a>
                </nav>
            </div>

            <div class="mt-10 border-t border-ink/10 pt-6 text-xs text-stone">
                &copy; {{ date('Y') }} Build With Dulen (BWD).
            </div>
        </div>
    </footer>
</body>
</html>
