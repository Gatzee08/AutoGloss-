<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasFactory;

    protected $table = 'programs';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
    ];

    protected $appends = [
        'image_url',
        'seo_url',
    ];

    /**
     * Otomatis membuat slug URL yang deskriptif dan unik (Week 14 - SEO URL Structure).
     */
    protected static function booted(): void
    {
        static::saving(function (Program $program) {
            if (!Schema::hasColumn($program->getTable(), 'slug')) {
                return;
            }

            if (empty($program->slug) || ($program->isDirty('name') && !$program->isDirty('slug'))) {
                $program->slug = static::generateUniqueSlug($program->name, $program->id);
            } else {
                $program->slug = static::generateUniqueSlug($program->slug, $program->id);
            }
        });
    }

    /**
     * Menghasilkan slug huruf kecil dengan tanda hubung (-) yang unik.
     */
    public static function generateUniqueSlug(?string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug((string) $source) ?: 'program';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Gunakan slug sebagai route key default agar URL deskriptif (/programs/program-a).
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Mendukung route binding via slug SEO maupun fallback ID numerik (kompatibilitas & 301 redirect).
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if ($field) {
            return $this->where($field, $value)->firstOrFail();
        }

        $bySlug = Schema::hasColumn($this->getTable(), 'slug')
            ? $this->where('slug', $value)->first()
            : null;

        if ($bySlug) {
            return $bySlug;
        }

        if (is_numeric($value)) {
            return $this->where('id', $value)->firstOrFail();
        }

        abort(404);
    }

    /**
     * Accessor untuk mendapatkan URL publik gambar program.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }

    /**
     * Accessor URL SEO kanonikal untuk halaman detail program.
     */
    public function getSeoUrlAttribute(): string
    {
        $identifier = !empty($this->slug) ? $this->slug : $this->id;
        return url('/programs/' . $identifier);
    }
}
