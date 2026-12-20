<?php

namespace App\Livewire;

use App\Models\DataRequest;
use App\Models\Organization;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;

class DataRequestForm extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $institution = '';

    public string $profession = '';

    public ?int $organization_id = null;

    #[Url(as: 'data', except: '')]
    public string $data_title = '';

    public string $purpose = '';

    public string $period = '';

    public string $format = 'CSV';

    public bool $agree = false;

    public string $website = ''; // honeypot anti-spam

    public ?string $ticket = null;

    // Lacak tiket
    #[Url(as: 'tiket', except: '')]
    public string $track = '';

    public function submit(): void
    {
        if ($this->website !== '') {
            return;
        }
        $key = 'permintaan:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('name', 'Terlalu banyak permintaan. Coba lagi dalam beberapa menit.');

            return;
        }

        $data = $this->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'institution' => 'nullable|string|max:150',
            'profession' => ['required', Rule::in(DataRequest::PROFESSIONS)],
            'organization_id' => 'nullable|exists:organizations,id',
            'data_title' => 'required|string|min:5|max:200',
            'purpose' => 'required|string|min:10|max:2000',
            'period' => 'nullable|string|max:60',
            'format' => 'required|in:CSV,XLSX,JSON,PDF',
            'agree' => 'accepted',
        ], [], [
            'name' => 'nama', 'email' => 'email', 'profession' => 'pekerjaan', 'data_title' => 'data yang diminta', 'purpose' => 'tujuan penggunaan', 'agree' => 'persetujuan',
        ]);
        unset($data['agree']);
        RateLimiter::hit($key, 600);

        $req = DataRequest::create($data);
        $this->ticket = $req->ticket;
        $this->track = $req->ticket;
        $this->reset('name', 'email', 'phone', 'institution', 'profession', 'organization_id', 'data_title', 'purpose', 'period', 'agree');
    }

    public function render()
    {
        $tracked = null;
        if (strlen(trim($this->track)) >= 6) {
            $tracked = DataRequest::where('ticket', strtoupper(trim($this->track)))->with('organization:id,name')->first();
        }

        return view('livewire.data-request-form', [
            'orgs' => Organization::active()->orderBy('name')->pluck('name', 'id'),
            'tracked' => $tracked,
        ]);
    }
}
