@extends('layouts.app')

@section('title', 'Guides — Build With Dulen')
@section('description', 'Practical training and mindset guides by Dulen Weerasingha to support The Aesthetic Program and The Hourglass Aesthetic Program.')

@section('content')
    <x-section surface="white" spacing="hero">
        <div class="max-w-2xl space-y-5">
            <p class="text-xs tracking-[0.2em] text-stone uppercase">
                Field Notes
            </p>
            <h1 class="font-serif text-4xl leading-[1.08] text-ink sm:text-5xl">
                Guides
            </h1>
            {{-- TODO: Replace placeholder intro --}}
            <p class="text-base leading-relaxed text-stone sm:text-lg">
                TODO: Practical guides I have written on strength training, weekly structure, and keeping a steady head when the work feels slow.
            </p>
        </div>
    </x-section>

    <x-section surface="marble" aria-labelledby="guides-list-heading">
        <h2 id="guides-list-heading" class="sr-only">Available Guides</h2>

        @php
            // TODO: Replace with real guides or link each guide to its own dedicated page when written.
            $guides = [
                [
                    'number' => '01',
                    'title' => 'TODO: Structuring a training week you can keep',
                    'summary' => 'TODO: How I think about choosing session days, managing fatigue, and building habits that fit around real responsibilities.',
                ],
                [
                    'number' => '02',
                    'title' => 'TODO: Form, tempo, and leaving ego at the door',
                    'summary' => 'TODO: Why clean repetitions and honest weight selection matter more than chasing numbers on a bad day.',
                ],
                [
                    'number' => '03',
                    'title' => 'TODO: Training when motivation is quiet',
                    'summary' => 'TODO: A straightforward approach to showing up with composure when energy is low and progress feels invisible.',
                ],
            ];
        @endphp

        <div class="divide-y divide-ink/10 border-y border-ink/10">
            @foreach ($guides as $guide)
                <article class="py-10 sm:py-12">
                    <div class="grid gap-4 md:grid-cols-12 md:items-baseline">
                        <p class="text-xs tracking-[0.2em] text-stone uppercase md:col-span-2">
                            Guide {{ $guide['number'] }}
                        </p>
                        <div class="space-y-3 md:col-span-10">
                            <h3 class="font-serif text-2xl text-ink sm:text-3xl">
                                {{ $guide['title'] }}
                            </h3>
                            <p class="max-w-2xl text-base leading-relaxed text-stone">
                                {{ $guide['summary'] }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </x-section>
@endsection
