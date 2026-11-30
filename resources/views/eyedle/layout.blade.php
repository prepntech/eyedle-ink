<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Independent tattooing by Shanna in New Brunswick, New Jersey.')">
    <title>@yield('title', 'Tattoo artist in New Brunswick, NJ') | Eyedle Ink</title>
    <link rel="icon" href="{{ asset('eyedle/images/favicon-color.jpg') }}" type="image/jpeg">
    <link rel="stylesheet" href="{{ asset('eyedle/site.css') }}">
    @if (request()->routeIs('consent.*', 'staff.*', 'login'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    @stack('head')
</head>
<body>
    <a class="skip" href="#main">Skip to content</a>
    <header class="header">
        <div class="wrap header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Eyedle Ink home">
                <img src="{{ asset('eyedle/images/mark.png') }}" alt="">
                <span>EYEDLE INK</span>
            </a>
            <nav aria-label="Main navigation">
                @foreach (['work' => 'Work', 'about' => 'About', 'aftercare' => 'Aftercare', 'contact' => 'Inquiries'] as $page => $label)
                    <a href="{{ route($page) }}" @if (request()->routeIs($page)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>
    <main id="main">@yield('content')</main>
    <footer class="footer">
        <div class="wrap footer-inner">
            <a class="brand" href="{{ route('home') }}">EYEDLE INK</a>
            <p>Independent tattooing by Shanna<br>New Brunswick, NJ · By appointment</p>
            <a href="mailto:{{ config('eyedle.email') }}">{{ config('eyedle.email') }}</a>
            <a href="{{ route('consent.form') }}">Tattoo consent</a>
            <a href="{{ route('staff.records') }}">Staff</a>
        </div>
    </footer>
</body>
</html>
