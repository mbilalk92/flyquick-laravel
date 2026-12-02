@php
    $headingLeft  = $data['heading_left'] ?? '';
    $headingRight = $data['heading_right'] ?? '';
    $groupsLeft   = $data['groups_left'] ?? [];
    $itemsRight   = $data['items_right'] ?? '';
    $note         = $data['note'] ?? '';
@endphp
<section class="section alt">
    <div class="shell two-col split-list">
        <div>
            <h2>{{ $headingLeft }}</h2>
            @foreach($groupsLeft as $group)
                @if(!empty($group['subheading']))<h3>{{ $group['subheading'] }}</h3>@endif
                <ul>
                    @foreach(preg_split('/\r?\n/', trim($group['items'] ?? '')) as $line)
                        @continue(trim($line) === '')
                        <li>{{ trim($line) }}</li>
                    @endforeach
                </ul>
            @endforeach
        </div>
        <div>
            <h2>{{ $headingRight }}</h2>
            <ul>
                @foreach(preg_split('/\r?\n/', trim($itemsRight)) as $line)
                    @continue(trim($line) === '')
                    <li>{{ trim($line) }}</li>
                @endforeach
            </ul>
            @if($note)<p class="proposal-note">{{ $note }}</p>@endif
        </div>
    </div>
</section>
