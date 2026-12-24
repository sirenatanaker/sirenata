<?php

namespace Modules\LandingPage\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class LandingGalleryVideo extends Model
{
    protected $table = 'landing_gallery_videos';

    protected $fillable = [
        'title',
        'description',
        'video_path',
        'thumbnail_path',
        'is_active',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getVideoUrlAttribute(): ?string
    {
        $path = trim((string) ($this->video_path ?? ''));
        if ($path === '') {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        $clean = ltrim($path, '/');
        if (Str::startsWith($clean, ['images/', 'storage/'])) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }

    public function getThumbnailUrlAttribute(): string
    {
        $path = trim((string) ($this->thumbnail_path ?? ''));
        if ($path === '') {
            return asset('images/gedung_kemnaker_bg.webp');
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        $clean = ltrim($path, '/');
        if (Str::startsWith($clean, ['images/', 'storage/'])) {
            return asset($clean);
        }

        return asset('storage/' . $clean);
    }
}
