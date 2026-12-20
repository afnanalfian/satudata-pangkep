<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Support\Stats;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    protected function json($data)
    {
        return response()->json($data, 200, ['Access-Control-Allow-Origin' => '*'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function datasets(Request $r)
    {
        $q = Dataset::published()->with(['organization:id,name,slug', 'sector:id,name,code,slug'])->search($r->query('q'))
            ->when($r->query('sektor'), fn ($q, $v) => $q->whereHas('sector', fn ($s) => $s->where('code', $v)->orWhere('slug', $v)))
            ->when($r->query('produsen'), fn ($q, $v) => $q->whereHas('organization', fn ($s) => $s->where('slug', $v)))
            ->when($r->query('sifat'), fn ($q, $v) => $q->where('nature', $v))
            ->orderBy('title');
        $page = $q->paginate(min(100, max(1, (int) $r->query('per_page', 25))))->withQueryString();

        return $this->json([
            'data' => collect($page->items())->map->toApi()->values(),
            'meta' => ['total' => $page->total(), 'halaman' => $page->currentPage(), 'per_halaman' => $page->perPage(), 'halaman_terakhir' => $page->lastPage()],
            'links' => ['berikutnya' => $page->nextPageUrl(), 'sebelumnya' => $page->previousPageUrl()],
        ]);
    }

    public function dataset(string $slug)
    {
        $d = Dataset::published()->where('slug', $slug)->with(['values', 'organization', 'sector'])->firstOrFail();

        return $this->json(['data' => $d->toApi(true)]);
    }

    public function sectors()
    {
        return $this->json(['data' => collect(Stats::sectors())->map(fn ($s) => ['kode' => $s['code'], 'nama' => $s['name'], 'slug' => $s['slug'], 'jumlah_dataset' => $s['total'], 'prioritas' => $s['prioritas']])]);
    }

    public function organizations()
    {
        return $this->json(['data' => collect(Stats::organizations())->map(fn ($o) => ['singkatan' => $o['short'], 'nama' => $o['name'], 'slug' => $o['slug'], 'jumlah_dataset' => $o['datasets_count']])]);
    }

    public function stats()
    {
        $s = Stats::summary();

        return $this->json(['data' => collect($s)->except('updated')->all() + ['diperbarui' => $s['updated']]]);
    }
}
