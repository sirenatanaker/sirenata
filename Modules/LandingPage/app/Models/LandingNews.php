<?php

namespace Modules\LandingPage\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class LandingNews extends Model
{
    protected $table = 'landing_news';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'author_name',
        'excerpt',
        'content',
        'tags',
        'image_path',
        'status',
        'published_at',
        'views',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'published_at' => 'date',
        'views'        => 'integer',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    public const DEFAULT_CATEGORIES = [
        'Tim Makro',
        'Analisis Ketenagakerjaan',
        'Tim Mikro',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function getImageUrlAttribute(): ?string
    {
        $path = trim((string) ($this->image_path ?? ''));
        if ($path === '') {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://', 'data:image'])) {
            return $path;
        }
        $clean = ltrim($path, '/');
        if (Str::startsWith($clean, ['images/', 'storage/'])) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }

    public function getDisplayExcerptAttribute(): string
    {
        if (filled($this->excerpt)) {
            return (string) $this->excerpt;
        }

        $plain = trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->content)) ?? '');

        return Str::limit($plain, 190);
    }

    public function getDisplayDateAttribute()
    {
        return $this->published_at ?? $this->created_at ?? now();
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'berita';
        }

        $slug = $base;
        $counter = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
