<?php

namespace Modules\LandingPage\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class LandingGalleryItem extends Model
{
    protected $table = 'landing_gallery_items';

    protected $fillable = [
        'category',
        'category_slug',
        'image_path',
        'aspect',
        'status',
        'taken_at',
        'likes',
        'created_by',
    ];

    protected $casts = [
        'taken_at' => 'date',
        'likes'    => 'integer',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    public const DEFAULT_CATEGORIES = [
        'Rencana Tenaga Kerja',
        'Bimbingan Teknis',
        'Seminar & Forum',
    ];

    public const ASPECT_OPTIONS = [
        'aspect-[4/3]'   => 'Lanskap Standar (4:3)',
        'aspect-[4/5]'   => 'Potret (4:5)',
        'aspect-square'  => 'Persegi (1:1)',
        'aspect-[16/10]' => 'Lanskap Lebar (16:10)',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $item) {
            if (filled($item->category)) {
                $item->category_slug = Str::slug($item->category);
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function getImageUrlAttribute(): string
    {
        $path = trim((string) ($this->image_path ?? ''));
        if ($path === '') {
            return asset('images/gedung_kemnaker_bg.webp');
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
}
