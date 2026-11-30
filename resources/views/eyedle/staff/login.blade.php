@extends('eyedle.layout')
@section('title', 'Staff sign-in')
@section('content')
<section class="wrap page reading">
    <article>
        <h1>Staff sign-in</h1>
        @error('email')<p role="alert">{{ $message }}</p>@enderror
        <form class="consent-form" method="POST" action="{{ route('staff.login') }}">
            @csrf
            <label>Email <input name="email" type="email" required maxlength="254" autocomplete="username"></label>
            <label>Password <input name="password" type="password" required autocomplete="current-password"></label>
            <button class="button" type="submit">Sign in</button>
        </form>
    </article>
</section>
@endsection
