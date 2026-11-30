@extends('eyedle.layout')
@section('title', 'Tattoo aftercare')

@section('content')
    <div class="wrap page reading">
        <article>
            <h1>Tattoo aftercare</h1>
            <p class="intro">Follow the instructions for the dressing you received. <a class="text-link" href="mailto:{{ config('eyedle.email') }}?subject=Tattoo%20aftercare">Email Shanna</a> if you have a question about your tattoo.</p>
            <section>
                <h2>Clear adhesive bandage</h2>
                <p>Shanna uses Recovery Derm Shield. Leave it on for the first five days as long as the seal stays intact. Fluid can collect under the bandage during the first 24–48 hours.</p>
                <ul>
                    <li>If the bandage leaks or the seal breaks, remove it as soon as you can get to a clean place. If the adhesive irritates your skin, remove it and wash the area gently.</li>
                    <li>You can shower while wearing it. Avoid soaking the bandage in a bath or pool. To remove it in the shower, find an edge and slowly peel it back.</li>
                    <li>Wash gently with fragrance-free antibacterial liquid soap and warm water. Blot dry with a clean paper towel.</li>
                    <li>Once dry, apply a very thin layer of Aquaphor. Wash twice daily and moisturize lightly when the tattoo feels dry. After two weeks, switch to fragrance-free lotion until healed.</li>
                </ul>
            </section>
            <section>
                <h2>Temporary Dri-Loc pad</h2>
                <ul>
                    <li>Remove the temporary pad after one hour and leave the tattoo uncovered.</li>
                    <li>Gently wash with fragrance-free antibacterial liquid soap and warm water two to three times a day for two weeks. Blot dry with a clean paper towel.</li>
                    <li>Apply a thin layer of Aquaphor when the tattoo feels dry for the first two weeks, then switch to fragrance-free lotion until healed.</li>
                </ul>
            </section>
            <section>
                <h2>While your tattoo heals</h2>
                <p>Avoid picking or scratching, tight clothing, heavy sweating, tanning, and soaking in pools or baths. Keep the tattoo out of direct sun until it heals.</p>
                <p>Contact a healthcare professional if you notice signs of infection, such as worsening redness or swelling, pus, or fever.</p>
            </section>
        </article>
    </div>
@endsection
