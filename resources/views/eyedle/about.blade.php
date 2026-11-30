@extends('eyedle.layout')
@section('title', 'About Shanna')

@section('content')
    <section class="wrap page split">
        <div>
            <h1>Hi, I’m Shanna.</h1>
            <p class="intro">I am a full-time tattoo artist who’s been tattooing since 2020. I love fine line, illustrative, traditional, floral, minimal and script work — and the conversations that bring those ideas to life.</p>
            <p>I also speak Spanish and would love to hear what you’re passionate about, whether it’s anime, your pets, or the music you’re listening to.</p>
            <p>I want you to feel comfortable asking questions and taking breaks in the chair. We can talk through the design and placement together before we start.</p>
            <a class="button" href="{{ route('contact') }}">Tell me what you’re imagining <span aria-hidden="true">↗</span></a>
        </div>
        <img class="portrait" src="{{ asset('eyedle/images/shanna.jpg') }}" alt="Shanna smiling">
    </section>
@endsection
