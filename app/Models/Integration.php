<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    protected $guarded = [];

    protected $casts = ['payload' => 'array', 'synced_at' => 'datetime'];

    public const STATUSES = ['aktif' => 'Aktif', 'pemeliharaan' => 'Pemeliharaan', 'nonaktif' => 'Nonaktif'];
}
