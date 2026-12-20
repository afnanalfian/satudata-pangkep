<?php

namespace App\Livewire;

use App\Models\Dataset;
use App\Models\Sector;
use App\Support\Stats;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DatasetBrowser extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $q = '';

    #[Url(except: '')]
    public string $sektor = '';

    #[Url(except: '')]
    public string $produsen = '';

    #[Url(except: '')]
    public string $sifat = '';

    #[Url(except: '')]
    public string $tag = '';

    #[Url(except: '')]
    public string $frekuensi = '';

    #[Url(except: 'terbaru')]
    public string $urut = 'terbaru';

    public function updated($name): void
    {
        $this->resetPage();
    }

    public function toggle(string $field, string $value): void
    {
        $this->{$field} = $this->{$field} === $value ? '' : $value;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'sektor', 'produsen', 'sifat', 'tag', 'frekuensi');
        $this->resetPage();
    }

    public function render()
    {
        $query = Dataset::published()->search($this->q)
            ->when($this->sektor, fn ($q) => $q->whereHas('sector', fn ($s) => $s->where('code', $this->sektor)))
            ->when($this->produsen, fn ($q) => $q->whereHas('organization', fn ($s) => $s->where('slug', $this->produsen)))
            ->when($this->sifat, fn ($q) => $q->where('nature', $this->sifat))
            ->when($this->tag === 'sdgs', fn ($q) => $q->where('is_sdgs', true))
            ->when($this->tag === 'spm', fn ($q) => $q->where('is_spm', true))
            ->when($this->frekuensi, fn ($q) => $q->where('frequency', $this->frekuensi))
            ->with(['organization:id,short,name', 'sector:id,code,name,color', 'values']);

        match ($this->urut) {
            'populer' => $query->orderByDesc('views'),
            'unduhan' => $query->orderByDesc('downloads'),
            'judul' => $query->orderBy('title'),
            default => $query->orderByDesc('updated_at'),
        };

        $orgs = collect(Stats::organizations())->filter(fn ($o) => $o['datasets_count'] > 0);

        return view('livewire.dataset-browser', [
            'datasets' => $query->paginate(12),
            'sectors' => Stats::sectors(),
            'orgs' => $orgs,
            'activeOrg' => $orgs->firstWhere('slug', $this->produsen),
            'activeSector' => $this->sektor ? Sector::where('code', $this->sektor)->first() : null,
        ]);
    }
}
