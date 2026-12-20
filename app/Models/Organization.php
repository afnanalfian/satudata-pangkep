<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public const TYPES = [
        'sekretariat' => 'Sekretariat',
        'badan' => 'Badan',
        'dinas' => 'Dinas',
        'kecamatan' => 'Kecamatan',
        'lainnya' => 'Lainnya',
    ];

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function getInitialsAttribute(): string
    {
        return mb_substr($this->short, 0, 3);
    }
}
