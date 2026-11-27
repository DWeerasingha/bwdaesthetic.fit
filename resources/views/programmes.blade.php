@extends('layouts.app')

@section('title', 'Programmes for Men and Women | Build With Dulen')
@section('description', 'TODO: Choose between The Aesthetic Programme for men and The Hourglass Programme for women. Honest one-on-one online coaching with Dulen.')

@section('content')
    <x-section surface="white" spacing="default">
        <div class="space-y-12">
            <div class="space-y-3">
                <p class="text-xs tracking-[0.2em] text-stone uppercase">
                    Coaching
                </p>
                <h1 class="font-serif text-4xl leading-[1.08] text-ink sm:text-5xl lg:text-6xl">
                    Choose your programme
                </h1>
            </div>

            <div class="grid gap-8 md:grid-cols-2 lg:gap-10">
                @foreach (config('programmes') as $programme)
                    <x-programme-card :programme="$programme" />
                @endforeach
            </div>

            <p class="mx-auto max-w-xl text-center text-xs leading-relaxed text-stone">
                Every client is screened before starting. If something needs a doctor first, I'll tell you.
                <a
                    href="{{ route('not-medical-advice') }}"
                    class="ml-1 text-ink underline decoration-ink/30 underline-offset-4 transition-colors duration-200 hover:decoration-ink"
                >
                    Not medical advice
                </a>
            </p>
        </div>
    </x-section>
@endsection
