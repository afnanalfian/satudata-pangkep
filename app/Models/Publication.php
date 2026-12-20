<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Publication extends Model
{
    protected $guarded = [];

    protected $casts = ['is_published' => 'boolean', 'is_featured' => 'boolean', 'published_at' => 'datetime'];

    public const TYPES = ['dokumen' => 'Dokumen', 'infografis' => 'Infografis', 'video' => 'Video'];

    public const COVER_STYLES = ['grid' => 'Kisi', 'bars' => 'Batang', 'rings' => 'Lingkaran', 'wave' => 'Gelombang'];

    protected static function booted(): void
    {
        static::creating(function (Publication $p) {
            if (blank($p->slug)) {
                $base = Str::slug(Str::limit($p->title, 80, ''));
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $p->slug = $slug;
            }
            $p->published_at ??= now();
        });
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->where('published_at', '<=', now());
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getYoutubeThumbAttribute(): ?string
    {
        return $this->youtube_id ? 'https://i.ytimg.com/vi/'.$this->youtube_id.'/hqdefault.jpg' : null;
    }
}
