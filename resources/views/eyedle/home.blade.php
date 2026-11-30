@extends('eyedle.layout')

@section('content')
    <section class="wrap hero">
        <div class="hero-copy">
            <p class="eyebrow">New Brunswick, New Jersey</p>
            <h1>Eyedle<br><em>Ink.</em></h1>
            <p class="intro">Custom tattoos by Shanna. Bring an idea, a sketch, or something you’ve been thinking about. We’ll make it yours together.</p>
            <div class="actions">
                <a class="button" href="{{ route('contact') }}">Start an inquiry <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="{{ route('work') }}">Explore the work</a>
            </div>
        </div>
        <figure class="hero-photo">
            <img src="{{ asset('eyedle/images/lotus-dragon.jpg') }}" alt="Lotus dragon tattoo by Shanna">
            <figcaption>Lotus dragon · Illustrative</figcaption>
        </figure>
    </section>
    <section class="wrap section" aria-labelledby="selected-work">
        <div class="section-heading">
            <h2 id="selected-work">Selected work</h2>
            <a class="text-link" href="{{ route('work') }}">Full portfolio</a>
        </div>
        <div class="gallery">
            @foreach (array_slice(config('eyedle.portfolio'), 1, 3) as $tattoo)
                @include('eyedle.tattoo', ['tattoo' => $tattoo])
            @endforeach
        </div>
    </section>
    <section class="wrap artist-block">
        <img src="{{ asset('eyedle/images/shanna.jpg') }}" loading="lazy" alt="Shanna, tattoo artist at Eyedle Ink">
        <div>
            <h2>Meet Shanna</h2>
            <p>Shanna (they/them) has been tattooing full time since 2020. Favorite styles include fine line, floral, illustrative, traditional, minimal, and script.</p>
            <a class="text-link" href="{{ route('about') }}">About the artist</a>
        </div>
    </section>
@endsection
