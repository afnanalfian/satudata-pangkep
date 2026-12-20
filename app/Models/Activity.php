<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** Metadata kegiatan statistik (sesuai format metadata INDAH/Romantik BPS). */
class Activity extends Model
{
    protected $guarded = [];

    public const STAT_TYPES = ['sektoral' => 'Statistik Sektoral', 'khusus' => 'Statistik Khusus', 'dasar' => 'Statistik Dasar'];

    public const METHODS = ['kompilasi' => 'Kompilasi Produk Administrasi', 'survei' => 'Survei', 'sensus' => 'Sensus', 'studi' => 'Studi / Kajian'];

    protected static function booted(): void
    {
        static::creating(function (Activity $a) {
            if (blank($a->slug)) {
                $base = Str::slug(Str::limit($a->title, 80, '')).'-'.$a->year;
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $a->slug = $slug;
            }
        });
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function variables(): HasMany
    {
        return $this->hasMany(Variable::class);
    }

    public function indicators(): HasMany
    {
        return $this->hasMany(Indicator::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published');
    }

    public function getStatTypeLabelAttribute(): string
    {
        return self::STAT_TYPES[$this->stat_type] ?? $this->stat_type;
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->method] ?? $this->method;
    }
}
