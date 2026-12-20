<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\Dataset;
use App\Models\Indicator;
use App\Models\Organization;
use App\Models\Publication;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $q = '';

    public function render()
    {
        $results = [];
        $term = trim($this->q);

        if (mb_strlen($term) >= 2) {
            $like = "%{$term}%";
            $results = [
                'Dataset' => Dataset::published()->search($term)->with('organization:id,short', 'sector:id,code,color')->orderByDesc('views')->take(6)->get()
                    ->map(fn ($d) => ['title' => $d->title, 'sub' => $d->organization->short.' · '.$d->code, 'url' => route('dataset.show', $d->slug), 'code' => $d->sector->code, 'color' => $d->sector->color]),
                'Metadata kegiatan' => Activity::published()->where('title', 'like', $like)->take(3)->get()
                    ->map(fn ($a) => ['title' => $a->title, 'sub' => $a->method_label.' · '.$a->year, 'url' => route('metadata.kegiatan', $a->slug), 'icon' => 'heroicon-o-document-magnifying-glass']),
                'Indikator' => Indicator::where('name', 'like', $like)->with('activity:id,slug,title')->take(3)->get()
                    ->map(fn ($i) => ['title' => $i->name, 'sub' => $i->activity?->title, 'url' => route('metadata.kegiatan', $i->activity->slug), 'icon' => 'heroicon-o-variable']),
                'Produsen data' => Organization::active()->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('short', 'like', $like))->take(3)->get()
                    ->map(fn ($o) => ['title' => $o->name, 'sub' => $o->short, 'url' => route('produsen.show', $o->slug), 'icon' => 'heroicon-o-building-office-2']),
                'Publikasi' => Publication::published()->where('title', 'like', $like)->take(3)->get()
                    ->map(fn ($p) => ['title' => $p->title, 'sub' => $p->type_label, 'url' => route('diseminasi.show', $p->slug), 'icon' => 'heroicon-o-book-open']),
            ];
            $results = array_filter($results, fn ($c) => $c->isNotEmpty());
        }

        return view('livewire.global-search', ['results' => $results]);
    }
}
