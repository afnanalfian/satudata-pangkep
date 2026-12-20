<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DataRequest extends Model
{
    protected $guarded = [];

    protected $casts = ['responded_at' => 'datetime'];

    public const STATUSES = ['baru' => 'Diterima', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];

    public const PROFESSIONS = ['Mahasiswa / Pelajar', 'Peneliti / Akademisi', 'ASN / Pemerintah', 'Swasta / Bisnis', 'Jurnalis / Media', 'LSM / Komunitas', 'Lainnya'];

    protected static function booted(): void
    {
        static::creating(function (DataRequest $r) {
            if (blank($r->ticket)) {
                do {
                    $ticket = 'SD-'.now()->format('ym').'-'.Str::upper(Str::random(5));
                } while (static::where('ticket', $ticket)->exists());
                $r->ticket = $ticket;
            }
        });
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
