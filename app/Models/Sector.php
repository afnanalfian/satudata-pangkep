<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sector extends Model
{
    protected $guarded = [];

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }
}
