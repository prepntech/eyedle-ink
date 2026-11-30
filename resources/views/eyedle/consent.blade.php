@extends('eyedle.layout')
@section('title', 'Tattoo consent')

@section('content')
<section class="wrap page reading">
    <article>
        <h1>Tattoo consent</h1>
        <p>Complete this form for your upcoming appointment. Your signed form and photo ID are available to authorized Eyedle Ink staff through a private login.</p>
        @if ($errors->any())
            <div class="note" role="alert">
                <p>Please correct the following and re-enter your details.</p>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <form class="consent-form" method="POST" enctype="multipart/form-data" action="{{ route('consent.store') }}" autocomplete="off">
            @csrf
            <fieldset>
                <legend>Your details</legend>
                <label>Full legal name <input name="name" required maxlength="120"></label>
                <label>Date of birth <input type="date" name="dob" required max="{{ today()->subYearsNoOverflow(18)->toDateString() }}"></label>
                <label>Phone <input type="tel" name="phone" required maxlength="50"></label>
                <label>Email <input type="email" name="email" required maxlength="254"></label>
                <label>Address (optional) <input name="address" maxlength="300"></label>
                <label>Government-issued photo ID (JPEG, PNG or WebP, up to 2 MB)
                    <input type="file" name="identification" accept="image/jpeg,image/png,image/webp" required>
                </label>
            </fieldset>
            <fieldset>
                <legend>Your tattoo and health information</legend>
                <label>Placement <input name="placement" required maxlength="120"></label>
                <label>Tattoo description <textarea name="description" required maxlength="1000" rows="3"></textarea></label>
                    <label>Allergies or medical conditions (optional) <textarea name="health_notes" maxlength="1000" rows="3"></textarea></label>
            </fieldset>
            <fieldset>
                <legend>Consent and signature</legend>
                @foreach (config('consent.statements') as $key => $statement)
                    <label class="consent-check"><input type="checkbox" name="{{ $key }}" value="1" required><span>{{ $statement }}</span></label>
                @endforeach
                <div role="group" aria-labelledby="photo-permission">
            <p id="photo-permission"><strong>Photo permission</strong></p>
            @foreach (config('consent.photo_options') as $key => $option)
                <label class="consent-check"><input type="radio" name="photos_release" value="{{ $key }}" required><span>{{ $option }}</span></label>
            @endforeach
        </div>
        <label>Signature (type your full legal name) <input name="signature" required maxlength="120"></label>
            </fieldset>
            <button class="button" type="submit">Submit consent form</button>
        </form>
    </article>
</section>
@endsection
