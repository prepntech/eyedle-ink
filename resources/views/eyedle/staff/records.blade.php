@extends('eyedle.layout')
@section('title', 'Consent submissions')
@section('content')
<section class="wrap page reading">
    <article>
        <h1>Consent submissions</h1>
        <form method="POST" action="{{ route('staff.logout') }}">@csrf <button class="button" type="submit">Sign out</button></form>
        @if ($records->isEmpty())
            <p>No consent forms have been submitted.</p>
        @else
            <ul>
                @foreach ($records as $record)
                    <li><a class="text-link" href="{{ route('staff.record', $record->id) }}">Submission {{ $record->id }}</a> · {{ $record->created_at }}</li>
                @endforeach
            </ul>
            @if ($records->hasPages())
                <nav aria-label="Submission pages">
                    @if ($records->previousPageUrl())
                        <a class="text-link" href="{{ $records->previousPageUrl() }}">Newer submissions</a>
                    @endif
                    @if ($records->nextPageUrl())
                        <a class="text-link" href="{{ $records->nextPageUrl() }}">Older submissions</a>
                    @endif
                </nav>
            @endif
        @endif
    </article>
</section>
@endsection
