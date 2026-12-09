<?php

namespace App\Models;

use Awcodes\Curator\Models\Media as CuratorMedia;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Hostinger's CDN edge (hcdn) mangles the query string on Curator's signed,
 * on-the-fly Glide resize route (/curator/media/...?w=...&s=...) before it
 * reaches the app — confirmed by the exact same signed URL validating fine
 * when hit directly on the origin, but failing HMAC verification (403) when
 * routed through the public domain's CDN. That breaks every thumbnail in the
 * admin Media Library grid. Front-end pages are unaffected since they only
 * ever use the plain `url` accessor (a static /storage/... file, no query
 * string), so it's safe to just serve the plain image for these sizes too —
 * it trades the on-the-fly resize for an image that always actually loads.
 *
 * Two separate call paths build Glide URLs in this package: the
 * thumbnail_url/medium_url/large_url accessors below, and getSignedUrl()
 * (used by the <x-curator::glider> component that actually renders the grid
 * thumbnails and the picker previews) — both need the same override.
 */
class Media extends CuratorMedia
{
    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(get: fn () => $this->url);
    }

    protected function mediumUrl(): Attribute
    {
        return Attribute::make(get: fn () => $this->url);
    }

    protected function largeUrl(): Attribute
    {
        return Attribute::make(get: fn () => $this->url);
    }

    public function getSignedUrl(array $params = [], bool $force = false): string
    {
        return $this->url;
    }
}
