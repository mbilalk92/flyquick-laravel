@php
    $heading       = $data['heading'] ?? 'Talk with Fly Quick';
    $text          = $data['text'] ?? 'Tell us what you need and our team will confirm the options available for your trip.';
    $whatsappLabel = $data['whatsapp_label'] ?? 'Message us on WhatsApp';
    $callLabel     = $data['call_label'] ?? ('Call ' . config('site.phone'));
@endphp
<section class="section cta-banner-section">
    <div class="site-shell">
        <div class="cta-banner">
            <div class="cta-banner-copy">
                <h2>{{ $heading }}</h2>
                @if($text)<p>{{ $text }}</p>@endif
            </div>
            <div class="cta-actions">
                <a class="button button-bright" href="{{ config('site.whatsapp') }}" target="_blank" rel="noopener">{{ $whatsappLabel }}</a>
                <a class="button button-white" href="{{ config('site.phone_href') }}">{{ $callLabel }}</a>
            </div>
        </div>
    </div>
</section>
