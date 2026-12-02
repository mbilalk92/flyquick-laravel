@php
    $eyebrow = $data['eyebrow'] ?? 'Destination guide';
    $heading = $data['heading'] ?? '';
    $intro   = $data['intro'] ?? '';
    $image   = $data['image_url'] ?? null;
@endphp
<section class="section">
    <div class="shell two-col guide-intro">
        <div>
            <p class="eyebrow">{{ $eyebrow }}</p>
            <h2>{{ $heading }}</h2>
            @if($intro)<p>{{ $intro }}</p>@endif
        </div>
        @if($image)
        <div class="guide-media">
            <img src="{{ $image }}" alt="{{ $data['image_alt'] ?? '' }}" loading="lazy">
        </div>
        @endif
    </div>
</section>
