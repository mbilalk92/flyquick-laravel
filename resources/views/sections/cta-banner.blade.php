@php
    $heading = $data['heading'] ?? 'Talk with Fly Quick';
    $text    = $data['text'] ?? 'Tell us what you need and our team will confirm the options available for your trip.';
    $buttons = $data['buttons'] ?? null;

    if (!$buttons) {
        $whatsappLabel = $data['whatsapp_label'] ?? 'Message us on WhatsApp';
        $callLabel     = $data['call_label'] ?? ('Call ' . config('site.phone'));
        $buttons = [
            ['label' => $whatsappLabel, 'href' => config('site.whatsapp'), 'style' => 'bright', 'new_tab' => true],
            ['label' => $callLabel, 'href' => config('site.phone_href'), 'style' => 'white', 'new_tab' => false],
        ];
    }
@endphp
<section class="section cta-banner-section">
    <div class="site-shell">
        <div class="cta-banner">
            <div class="cta-banner-copy">
                <h2>{{ $heading }}</h2>
                @if($text)<p>{{ $text }}</p>@endif
            </div>
            @if(count($buttons))
            <div class="cta-actions">
                @foreach($buttons as $button)
                <a class="button {{ ($button['style'] ?? 'bright') === 'white' ? 'button-white' : 'button-bright' }}"
                   href="{{ $button['href'] ?? '#' }}"
                   @if(!empty($button['new_tab'])) target="_blank" rel="noopener" @endif>{{ $button['label'] ?? '' }}</a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>
