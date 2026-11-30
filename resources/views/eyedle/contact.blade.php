@extends('eyedle.layout')
@section('title', 'Tattoo inquiries')

@section('content')
    <section class="wrap page split">
        <div>
            <h1>Let’s talk tattoos.</h1>
            <p class="intro">Tell Shanna what you’re imagining. It’s fine if you’re still working out the details.</p>
            <a class="button" href="mailto:{{ config('eyedle.email') }}?subject=Tattoo%20inquiry">Email Shanna <span aria-hidden="true">↗</span></a>
            <p><a class="text-link" href="mailto:{{ config('eyedle.email') }}">{{ config('eyedle.email') }}</a></p>
        </div>
        <aside class="note">
            <h2>What to include</h2>
            <ul>
                <li>Your tattoo idea and any reference images</li>
                <li>Approximate size and placement</li>
                <li>Any scheduling preferences</li>
            </ul>
            <p>New Brunswick, New Jersey<br>By appointment only</p>
        </aside>
    </section>
@endsection
