@php([$image, $name, $style] = $tattoo)
<figure class="tattoo" data-style="{{ $style }}">
    <a href="{{ asset('eyedle/images/'.$image) }}">
        <img src="{{ asset('eyedle/images/'.$image) }}" alt="{{ $name }} tattoo by Shanna" loading="lazy" decoding="async">
    </a>
    <figcaption><strong>{{ $name }}</strong><span>{{ $style }}</span></figcaption>
</figure>
