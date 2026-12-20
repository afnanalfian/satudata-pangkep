<?php

namespace App\Livewire;

use App\Models\Activity;
use App\Models\Indicator;
use App\Models\Variable;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/** Metadata statistik: tab Kegiatan, Variabel, Indikator. */
class MetadataBrowser extends Component
{
    use WithPagination;

    #[Url(except: 'kegiatan')]
    public string $tab = 'kegiatan';

    #[Url(except: '')]
    public string $tahun = '';

    #[Url(except: '')]
    public string $q = '';

    public function setTab(string $tab): void
    {
        $this->tab = in_array($tab, ['kegiatan', 'variabel', 'indikator'], true) ? $tab : 'kegiatan';
        $this->resetPage();
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $term = trim($this->q);
        $yearFilter = fn ($q) => $q->when($this->tahun, fn ($w) => $w->where('year', $this->tahun));

        $items = match ($this->tab) {
            'variabel' => Variable::with('activity.organization:id,name,short')
                ->whereHas('activity', fn ($a) => $yearFilter($a->published()))
                ->when($term, fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('definition', 'like', "%{$term}%")))
                ->latest('updated_at')->paginate(10),
            'indikator' => Indicator::with('activity.organization:id,name,short')
                ->whereHas('activity', fn ($a) => $yearFilter($a->published()))
                ->when($term, fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('definition', 'like', "%{$term}%")))
                ->latest('updated_at')->paginate(10),
            default => $yearFilter(Activity::published())->with('organization:id,name,short')->withCount('variables', 'indicators')
                ->when($term, fn ($q) => $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")->orWhere('sector_label', 'like', "%{$term}%")))
                ->latest('updated_at')->paginate(10),
        };

        return view('livewire.metadata-browser', [
            'items' => $items,
            'years' => Activity::published()->distinct()->orderByDesc('year')->pluck('year'),
            'counts' => ['kegiatan' => Activity::published()->count(), 'variabel' => Variable::count(), 'indikator' => Indicator::count()],
        ]);
    }
}
