@php
    $eyebrow = $data['eyebrow'] ?? '';
    $heading = $data['heading'] ?? '';
    $intro   = $data['intro'] ?? '';
    $days    = $data['days'] ?? [];
@endphp
<section class="section">
    <div class="site-shell">
        @if($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <h2>{{ $heading }}</h2>
        @if($intro)<p class="proposal-intro">{{ $intro }}</p>@endif
        @if($days)
        <div class="faq-list">
            @foreach($days as $day)
            <details>
                <summary>{{ $day['label'] ?? '' }}<span>+</span></summary>
                <p>{{ $day['text'] ?? '' }}</p>
            </details>
            @endforeach
        </div>
        @endif
    </div>
</section>
