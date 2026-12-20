<?php

namespace App\Models;

use App\Support\Stats;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Dataset extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_sdgs' => 'boolean',
        'is_spm' => 'boolean',
        'is_available' => 'boolean',
        'input_at' => 'date',
    ];

    public const NATURES = ['prioritas' => 'Data Prioritas', 'non_prioritas' => 'Data Non Prioritas'];

    public const FREQUENCIES = ['tahunan' => 'Tahunan', 'semesteran' => 'Semesteran', 'triwulanan' => 'Triwulanan', 'bulanan' => 'Bulanan'];

    public const STATUSES = ['draft' => 'Draf', 'review' => 'Menunggu verifikasi', 'published' => 'Terbit', 'rejected' => 'Perlu perbaikan'];

    public const CHARTS = ['bar' => 'Batang', 'line' => 'Garis', 'hbar' => 'Batang mendatar', 'donut' => 'Donat'];

    protected static function booted(): void
    {
        static::creating(function (Dataset $d) {
            $d->slug ??= static::uniqueSlug($d->title);
            $d->input_at ??= now();
        });
        static::saved(fn () => Stats::flush());
        static::deleted(fn () => Stats::flush());
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug(Str::limit($title, 80, ''));
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function values(): HasMany
    {
        return $this->hasMany(DatasetValue::class)->orderBy('year')->orderBy('sort');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published');
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }

        return $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")
            ->orWhere('code', 'like', "%{$term}%")
            ->orWhere('tags', 'like', "%{$term}%")
            ->orWhere('description', 'like', "%{$term}%"));
    }

    public function getNatureLabelAttribute(): string
    {
        return self::NATURES[$this->nature] ?? $this->nature;
    }

    public function getFrequencyLabelAttribute(): string
    {
        return self::FREQUENCIES[$this->frequency] ?? $this->frequency;
    }

    public function getTagListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->tags))));
    }

    /** Tahun-tahun data yang tersedia (urut naik). */
    public function years(): array
    {
        return $this->values->pluck('year')->unique()->sort()->values()->all();
    }

    /** Label rincian (kolom), urut sesuai input. */
    public function labels(): array
    {
        return $this->values->sortBy('sort')->pluck('label')->unique()->values()->all();
    }

    /** Matriks [label => [tahun => nilai]] untuk tabel & grafik. */
    public function matrix(): array
    {
        $m = [];
        foreach ($this->labels() as $label) {
            $m[$label] = [];
        }
        foreach ($this->values as $v) {
            $m[$v->label][$v->year] = $v->value === null ? null : (float) $v->value;
        }

        return $m;
    }

    /** Total per tahun (untuk tren). */
    public function totals(): array
    {
        $t = [];
        foreach ($this->values as $v) {
            $t[$v->year] = ($t[$v->year] ?? 0) + (float) $v->value;
        }
        ksort($t);

        return $t;
    }

    public function isPercentage(): bool
    {
        return in_array(mb_strtolower((string) $this->unit), ['%', 'persen', 'indeks', 'rasio', 'tahun'], true);
    }

    /** Nilai ringkas tahun terakhir: jumlah, atau rata-rata bila satuannya persen/indeks. */
    public function latestSummary(): ?float
    {
        $years = $this->years();
        if (! $years) {
            return null;
        }
        $last = end($years);
        $vals = $this->values->where('year', $last)->pluck('value')->filter(fn ($v) => $v !== null)->map(fn ($v) => (float) $v);
        if ($vals->isEmpty()) {
            return null;
        }

        return $this->isPercentage() ? round($vals->avg(), 2) : $vals->sum();
    }

    public function toCsv(): string
    {
        $years = $this->years();
        $out = fopen('php://temp', 'r+');
        fputcsv($out, array_merge([$this->dimension ?: 'Rincian'], array_map('strval', $years)));
        foreach ($this->matrix() as $label => $row) {
            fputcsv($out, array_merge([$label], array_map(fn ($y) => $row[$y] ?? '', $years)));
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $csv;
    }

    public function toApi(bool $withData = false): array
    {
        $arr = [
            'id' => $this->id,
            'kode' => $this->code,
            'judul' => $this->title,
            'slug' => $this->slug,
            'produsen' => $this->organization?->name,
            'kategori_sektoral' => $this->sector?->name,
            'sifat' => $this->nature_label,
            'sdgs' => $this->is_sdgs,
            'spm' => $this->is_spm,
            'frekuensi' => $this->frequency_label,
            'satuan' => $this->unit,
            'rincian' => $this->dimension,
            'lisensi' => $this->license,
            'tersedia' => $this->is_available,
            'diperbarui' => $this->updated_at?->toIso8601String(),
            'url' => route('dataset.show', $this->slug),
        ];
        if ($withData) {
            $arr['deskripsi'] = $this->description;
            $arr['data'] = $this->values->map(fn ($v) => ['tahun' => $v->year, 'rincian' => $v->label, 'nilai' => $v->value === null ? null : (float) $v->value])->values();
        }

        return $arr;
    }
}
