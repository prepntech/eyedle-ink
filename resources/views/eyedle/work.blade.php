@extends('eyedle.layout')
@section('title', 'Tattoo portfolio')
@push('head')
    <script src="{{ asset('eyedle/gallery.js') }}" defer></script>
@endpush

@section('content')
    <section class="wrap page">
        <h1>Tattoo portfolio</h1>
        <p class="intro">Browse Shanna’s work by style. Select a photo to see it full size.</p>
        <div class="filters" aria-label="Filter by tattoo style" role="group" hidden>
            @foreach (['All work', ...array_unique(array_column(config('eyedle.portfolio'), 2))] as $style)
                <button type="button" data-filter="{{ $style }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $style }}</button>
            @endforeach
        </div>
        <p class="sr-only" role="status" id="gallery-status"></p>
        <div class="gallery">
            @foreach (config('eyedle.portfolio') as $tattoo)
                @include('eyedle.tattoo', ['tattoo' => $tattoo])
            @endforeach
        </div>
    </section>
@endsection
