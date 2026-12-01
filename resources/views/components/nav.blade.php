@php
    $links = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Client Login', 'route' => 'client-login'],
        ['label' => 'Programme', 'route' => 'programme'],
        // ['label' => 'Guides', 'route' => 'guides'],
        ['label' => 'About', 'route' => 'about'],
    ];

    $isHeroPage = request()->routeIs('home');
@endphp

<header
    data-site-header
    data-has-hero="{{ $isHeroPage ? 'true' : 'false' }}"
    class="{{ $isHeroPage ? 'absolute inset-x-0 top-0 z-40 border-b border-transparent bg-transparent' : 'sticky top-0 z-40 border-b border-ink/10 bg-white' }} transition-colors duration-200"
>
    <nav aria-label="Primary" class="mx-auto max-w-6xl px-6 sm:px-10">
        <div data-nav-row class="flex items-center justify-between {{ $isHeroPage ? 'py-4' : 'py-2.5' }} transition-all duration-200">
            <a
                href="{{ route('home') }}"
                data-nav-logo-wrap
                class="inline-flex items-center rounded-sm {{ $isHeroPage ? 'bg-white/95 px-2.5 py-1' : '' }} transition-colors duration-200"
            >
                <img
                    src="{{ asset('images/bwd-logo.png') }}"
                    alt="Build With Dulen"
                    width="993"
                    height="475"
                    class="h-[44px] w-auto mix-blend-multiply md:h-[56px]"
                >
            </a>

            <button
                type="button"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="mobile-nav-menu"
                aria-label="Open navigation menu"
                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-sm bg-white/90 text-ink md:hidden"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>

            <ul class="hidden items-center gap-9 md:flex">
                @foreach ($links as $link)
                    @php
                        $isActive = request()->routeIs($link['route']);
                    @endphp
                    <li>
                        <a
                            href="{{ route($link['route']) }}"
                            @if ($isActive) aria-current="page" @endif
                            class="nav-link inline-block py-1 font-sans text-xs font-medium uppercase tracking-[0.12em] text-ink"
                        >
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>

    <div
        id="mobile-nav-menu"
        data-nav-menu
        role="dialog"
        aria-modal="true"
        aria-label="Site navigation"
        class="fixed inset-0 z-50 hidden flex-col justify-between bg-white px-6 py-5 md:hidden"
    >
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center">
                <img
                    src="{{ asset('images/bwd-logo.png') }}"
                    alt="Build With Dulen"
                    width="993"
                    height="475"
                    class="h-[44px] w-auto mix-blend-multiply"
                >
            </a>

            <button
                type="button"
                data-nav-close
                aria-label="Close navigation menu"
                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center text-ink"
            >
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <ul class="my-auto flex flex-col gap-7">
            @foreach ($links as $link)
                @php
                    $isActive = request()->routeIs($link['route']);
                @endphp
                <li>
                    <a
                        href="{{ route($link['route']) }}"
                        @if ($isActive) aria-current="page" @endif
                        class="block font-serif text-4xl leading-tight text-ink transition-opacity duration-200 hover:opacity-70 {{ $isActive ? 'underline decoration-ink/40 underline-offset-8' : '' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        <p class="text-xs tracking-[0.18em] text-stone uppercase">
            Build With Dulen
        </p>
    </div>
</header>
