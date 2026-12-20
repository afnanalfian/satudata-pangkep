<?php

namespace App\Livewire;

use App\Models\Dataset;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/** Tabel daftar data prioritas (beranda, halaman data prioritas, infografik sektor). */
class PriorityTable extends Component
{
    use WithPagination;

    public ?int $limit = null;

    public ?int $sectorId = null;

    public bool $allNatures = false;

    #[Url(as: 'cari', except: '')]
    public string $q = '';

    #[Url(as: 'status', except: '')]
    public string $status = '';

    public function updated(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Dataset::published()
            ->when(! $this->allNatures, fn ($q) => $q->where('nature', 'prioritas'))
            ->when($this->sectorId, fn ($q) => $q->where('sector_id', $this->sectorId))
            ->when($this->status === 'tersedia', fn ($q) => $q->where('is_available', true))
            ->when($this->status === 'belum', fn ($q) => $q->where('is_available', false))
            ->where(fn ($w) => $w->search($this->q)->orWhereHas('organization', fn ($o) => $o->where('name', 'like', "%{$this->q}%")->orWhere('short', 'like', "%{$this->q}%"))
                ->orWhereHas('sector', fn ($s) => $s->where('name', 'like', "%{$this->q}%")))
            ->with(['organization:id,short,name', 'sector:id,code,name,color'])
            ->orderByDesc('updated_at');

        return view('livewire.priority-table', [
            'rows' => $this->limit ? $query->take($this->limit)->get() : $query->paginate(15),
        ]);
    }
}
