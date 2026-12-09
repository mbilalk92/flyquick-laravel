<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'template', 'meta_title', 'meta_description', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];

    /**
     * Normalise on every write, regardless of entry point (admin form, tinker,
     * future import scripts). Prevents slugs like "/location/canada/" that the
     * public route can never match since {slug} never carries a leading slash.
     */
    protected function slug(): Attribute
    {
        return Attribute::make(
            set: function (string $value) {
                $value = strtolower(trim($value));

                if ($value === '/') {
                    return $value;
                }

                $value = trim($value, '/');
                $value = preg_replace('#/+#', '/', $value);

                return $value;
            },
        );
    }

    public function pageSections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function activeSections(): HasMany
    {
        return $this->pageSections()->where('is_active', true);
    }

    /**
     * Duplicate this page and all of its sections under a new, unique slug.
     * The copy is unpublished so it can be edited safely before going live.
     */
    public function duplicate(): self
    {
        // Build the copy from fillable attributes only — replicate() would also
        // drag along any non-column attributes the loading query attached (e.g.
        // the Pages table's withCount('pageSections') -> page_sections_count),
        // which then fails as an unknown column on insert.
        $copy = new static(Arr::only($this->getAttributes(), $this->getFillable()));
        $copy->title = $this->title . ' (Copy)';
        $copy->slug = static::uniqueSlugFrom($this->slug);
        $copy->is_published = false;
        $copy->save();

        foreach ($this->pageSections as $section) {
            $copy->pageSections()->create(
                Arr::only($section->toArray(), ['section_id', 'section_type', 'data', 'sort_order', 'is_active'])
            );
        }

        return $copy;
    }

    protected static function uniqueSlugFrom(string $slug): string
    {
        $base = ($slug === '/' ? 'home' : $slug) . '-copy';
        $candidate = $base;
        $i = 2;

        while (static::where('slug', $candidate)->exists()) {
            $candidate = $base . '-' . $i;
            $i++;
        }

        return $candidate;
    }
}
