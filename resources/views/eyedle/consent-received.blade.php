@extends('eyedle.layout')
@section('title', 'Consent received')
@section('content')
<section class="wrap page">
    <h1>Consent received</h1>
    <p>Your signed form was submitted. If you need to correct anything, contact Shanna.</p>
    <a class="text-link" href="{{ route('home') }}">Return home</a>
</section>
@endsection
