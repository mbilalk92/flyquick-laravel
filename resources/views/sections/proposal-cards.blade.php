@php
    $eyebrow   = $data['eyebrow'] ?? 'First proposed journey';
    $heading   = $data['heading'] ?? '';
    $intro     = $data['intro'] ?? '';
    $proposals = $data['proposals'] ?? [];
    $note      = $data['note'] ?? '';
@endphp
<section class="section proposal-cards-section">
    <div class="site-shell">
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h2>{{ $heading }}</h2>
        @if($intro)<p class="proposal-intro">{{ $intro }}</p>@endif
        @if($proposals)
        <div class="proposal-grid">
            @foreach($proposals as $p)
            <article class="card proposal-card">
                <h3>{{ $p['title'] ?? '' }}</h3>
                <p>{{ $p['desc'] ?? '' }}</p>
                @if(!empty($p['link']))
                <a class="quiet-link dark" href="{{ $p['link'] }}">{{ $p['label'] ?? 'See itinerary and inclusions →' }}</a>
                @endif
            </article>
            @endforeach
        </div>
        @endif
        @if($note)<p class="proposal-note">{{ $note }}</p>@endif
    </div>
</section>
