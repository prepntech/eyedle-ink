@extends('eyedle.layout')
@section('title', 'Consent submission')
@section('content')
<section class="wrap page reading">
    <article>
        <a class="text-link" href="{{ route('staff.records') }}">Back to submissions</a>
        <h1>Submission {{ $entry->id }}</h1>
        <p>Received {{ $entry->created_at }}</p>
        <div class="actions">
            <a class="button" href="{{ route('staff.download', $entry->id) }}">Download signed form</a>
            <a class="text-link" href="{{ route('staff.identification', $entry->id) }}">Download photo ID</a>
        </div>
        <dl>
            @foreach (config('consent.fields') as $key => $label)
                <dt><strong>{{ $label }}</strong></dt>
                <dd>{{ $answers['fields'][$key] ?? '—' }}</dd>
            @endforeach
        </dl>
        <h2>Accepted statements</h2>
        <ul>@foreach ($answers['statements'] as $statement)<li>{{ $statement }}</li>@endforeach</ul>
    </article>
</section>
@endsection
