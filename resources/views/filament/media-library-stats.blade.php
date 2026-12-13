@php
    $model = config('curator.model');
    $images = $model::query()->where('type', 'like', 'image/%')->count();
    $videos = $model::query()->where('type', 'like', 'video/%')->count();
    $total = $model::query()->count();
    $other = $total - $images - $videos;
@endphp

<div class="flex flex-wrap items-center gap-2 mb-4">
    <x-filament::badge color="primary" icon="heroicon-m-photo">
        {{ number_format($images) }} {{ \Illuminate\Support\Str::plural('image', $images) }}
    </x-filament::badge>

    <x-filament::badge color="info" icon="heroicon-m-video-camera">
        {{ number_format($videos) }} {{ \Illuminate\Support\Str::plural('video', $videos) }}
    </x-filament::badge>

    @if ($other > 0)
        <x-filament::badge color="gray" icon="heroicon-m-document">
            {{ number_format($other) }} other
        </x-filament::badge>
    @endif

    <x-filament::badge color="success">
        {{ number_format($total) }} total
    </x-filament::badge>
</div>
