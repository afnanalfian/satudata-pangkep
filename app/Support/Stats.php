<?php

namespace App\Support;

use App\Models\Activity;
use App\Models\Dataset;
use App\Models\Indicator;
use App\Models\Organization;
use App\Models\Sector;
use App\Models\Variable;
use Illuminate\Support\Facades\Cache;

/** Agregat ringkas untuk beranda & infografik (di-cache, dibersihkan saat dataset berubah). */
class Stats
{
    public const TTL = 600;

    public static function flush(): void
    {
        foreach (['summary', 'sectors', 'years', 'orgs'] as $k) {
            Cache::forget('stats.'.$k);
        }
    }

    public static function summary(): array
    {
        return Cache::remember('stats.summary', self::TTL, function () {
            $q = Dataset::published();
            $total = (clone $q)->count();
            $available = (clone $q)->where('is_available', true)->count();

            return [
                'total' => $total,
                'available' => $available,
                'unavailable' => $total - $available,
                'prioritas' => (clone $q)->where('nature', 'prioritas')->count(),
                'non_prioritas' => (clone $q)->where('nature', 'non_prioritas')->count(),
                'prioritas_available' => (clone $q)->where('nature', 'prioritas')->where('is_available', true)->count(),
                'sdgs' => (clone $q)->where('is_sdgs', true)->count(),
                'spm' => (clone $q)->where('is_spm', true)->count(),
                'activities' => Activity::published()->count(),
                'variables' => Variable::count(),
                'indicators' => Indicator::count(),
                'organizations' => Organization::active()->whereHas('datasets', fn ($d) => $d->published())->count(),
                'downloads' => (int) (clone $q)->sum('downloads'),
                'views' => (int) (clone $q)->sum('views'),
                'updated' => (clone $q)->max('updated_at'),
            ];
        });
    }

    /** Per kategori sektoral: jumlah, prioritas, tersedia, persentase terhadap total. */
    public static function sectors(): array
    {
        return Cache::remember('stats.sectors', self::TTL, function () {
            $total = max(1, Dataset::published()->count());

            return Sector::orderBy('sort')->withCount([
                'datasets as total' => fn ($q) => $q->published(),
                'datasets as prioritas' => fn ($q) => $q->published()->where('nature', 'prioritas'),
                'datasets as non_prioritas' => fn ($q) => $q->published()->where('nature', 'non_prioritas'),
                'datasets as available' => fn ($q) => $q->published()->where('is_available', true),
                'datasets as sdgs' => fn ($q) => $q->published()->where('is_sdgs', true),
            ])->get()->map(fn ($s) => [
                'id' => $s->id, 'code' => $s->code, 'name' => $s->name, 'slug' => $s->slug, 'icon' => $s->icon, 'color' => $s->color,
                'description' => $s->description, 'total' => $s->total, 'prioritas' => $s->prioritas, 'non_prioritas' => $s->non_prioritas,
                'available' => $s->available, 'sdgs' => $s->sdgs, 'pct' => round($s->total / $total * 100, 2),
            ])->all();
        });
    }

    /** Jumlah dataset menurut tahun input (baru per tahun & kumulatif). */
    public static function years(): array
    {
        return Cache::remember('stats.years', self::TTL, function () {
            $rows = Dataset::published()->whereNotNull('input_at')->get(['input_at'])->groupBy(fn ($d) => $d->input_at->year)->map->count();
            $from = min(2016, $rows->keys()->min() ?? 2016);
            $to = (int) date('Y');
            $out = [];
            $cum = 0;
            for ($y = $from; $y <= $to; $y++) {
                $cum += $rows[$y] ?? 0;
                $out[$y] = ['new' => $rows[$y] ?? 0, 'cumulative' => $cum];
            }

            return $out;
        });
    }

    /** Produsen data dengan jumlah dataset terbit. */
    public static function organizations(): array
    {
        return Cache::remember('stats.orgs', self::TTL, fn () => Organization::active()
            ->withCount(['datasets' => fn ($q) => $q->published()])
            ->orderByRaw("CASE type WHEN 'kecamatan' THEN 1 ELSE 0 END")->orderBy('name')
            ->get(['id', 'name', 'short', 'slug', 'type'])->toArray());
    }
}
