@extends('layouts.app')

@section('title', $title . ' — Build With Dulen')
@section('description', $title . ' on Build With Dulen — online fitness coaching with The Aesthetic Program and The Hourglass Aesthetic Program.')

@section('content')
    <x-section surface="white">
        <div class="max-w-2xl space-y-6">
            <p class="text-xs tracking-[0.2em] text-stone uppercase">TODO Placeholder</p>
            <h1 class="font-serif text-4xl text-ink sm:text-5xl">{{ $title }}</h1>
            <p class="text-base leading-relaxed text-stone">
                TODO: This page is a placeholder while the site foundation is being built.
            </p>
            <div class="pt-2">
                <x-button :href="route('home')" variant="secondary">
                    Back to Home
                </x-button>
            </div>
        </div>
    </x-section>
@endsection
