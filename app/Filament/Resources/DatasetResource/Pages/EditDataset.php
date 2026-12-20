<?php

namespace App\Filament\Resources\DatasetResource\Pages;

use App\Filament\Resources\DatasetResource;
use App\Filament\Support\Workflow;
use App\Models\ActivityLog;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditDataset extends EditRecord
{
    protected static string $resource = DatasetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('impor')->label('Impor CSV')->icon('heroicon-o-arrow-up-tray')->color('gray')
                ->modalDescription('Tempel tabel dari Excel/Google Sheets atau CSV. Baris pertama: nama rincian lalu tahun-tahun. Contoh: Kecamatan,2023,2024')
                ->schema([
                    Textarea::make('csv')->label('Data')->rows(12)->required()->placeholder("Kecamatan,2023,2024\nPangkajene,45120,45880\nMinasatene,37010,37440"),
                    Toggle::make('replace')->label('Ganti semua nilai lama')->default(true),
                ])
                ->action(function (array $data) {
                    $count = $this->importCsv($data['csv'], (bool) $data['replace']);
                    $this->fillForm();
                    Notification::make()->success()->title("{$count} nilai diimpor")->send();
                }),
            Workflow::submit()->record($this->getRecord()),
            Workflow::approve()->record($this->getRecord()),
            Workflow::reject()->record($this->getRecord()),
            Action::make('lihat')->label('Lihat di portal')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                ->url(fn () => route('dataset.show', $this->getRecord()->slug), shouldOpenInNewTab: true)->visible(fn () => $this->getRecord()->status === 'published'),
            DeleteAction::make(),
        ];
    }

    /** Impor tabel lebar (rincian × tahun). Pemisah koma, titik koma, atau tab. */
    public function importCsv(string $text, bool $replace): int
    {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', trim($text)))));
        if (count($lines) < 2) {
            return 0;
        }
        $sep = str_contains($lines[0], "\t") ? "\t" : (substr_count($lines[0], ';') > substr_count($lines[0], ',') ? ';' : ',');
        $head = str_getcsv($lines[0], $sep);
        $years = array_map(fn ($y) => (int) trim($y), array_slice($head, 1));
        $record = $this->getRecord();
        if ($replace) {
            $record->values()->delete();
        }
        $n = 0;
        foreach (array_slice($lines, 1) as $sort => $line) {
            $cells = str_getcsv($line, $sep);
            $label = trim($cells[0] ?? '');
            if ($label === '') {
                continue;
            }
            foreach ($years as $i => $year) {
                $raw = trim($cells[$i + 1] ?? '');
                if ($year < 1900 || $raw === '') {
                    continue;
                }
                // Dukung format angka Indonesia (1.234,5) maupun internasional (1234.5)
                $num = preg_match('/^-?[\d.]+,\d+$/', $raw) || preg_match('/^-?\d{1,3}(\.\d{3})+$/', $raw) ? str_replace(['.', ','], ['', '.'], $raw) : str_replace(',', '', $raw);
                $record->values()->updateOrCreate(['year' => $year, 'label' => $label], ['value' => is_numeric($num) ? $num : null, 'sort' => $sort]);
                $n++;
            }
        }
        $record->touch();
        ActivityLog::record('impor', $record, "Impor {$n} nilai ke dataset {$record->title}");

        return $n;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = auth()->user();
        if ($user->scopedOrganizationId()) {
            $data['organization_id'] = $user->scopedOrganizationId();
            // Perubahan oleh produsen pada data terbit perlu diverifikasi ulang
            if ($this->getRecord()->status === 'published') {
                $data['status'] = 'review';
            }
        }

        return $data;
    }
}
