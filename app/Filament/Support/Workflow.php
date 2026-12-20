<?php

namespace App\Filament\Support;

use App\Models\ActivityLog;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

/** Aksi alur verifikasi data: ajukan (produsen) → terbitkan / kembalikan (walidata & pembina). */
class Workflow
{
    public static function submit(): Action
    {
        return Action::make('ajukan')->label('Ajukan verifikasi')->icon('heroicon-o-paper-airplane')->color('info')
            ->visible(fn (Model $record) => in_array($record->status, ['draft', 'rejected'], true) && auth()->user()->canEditData() && auth()->user()->ownsOrganization($record->organization_id))
            ->requiresConfirmation()->modalDescription('Data akan diperiksa walidata sebelum terbit di portal.')
            ->action(function (Model $record) {
                $record->update(['status' => 'review']);
                ActivityLog::record('ajukan', $record, 'Mengajukan verifikasi: '.$record->title);
                Notification::make()->success()->title('Diajukan untuk verifikasi')->send();
            });
    }

    public static function approve(): Action
    {
        return Action::make('terbitkan')->label('Setujui & terbitkan')->icon('heroicon-o-check-badge')->color('success')
            ->visible(fn (Model $record) => $record->status !== 'published' && auth()->user()->canVerify())
            ->requiresConfirmation()
            ->action(function (Model $record) {
                $record->update(['status' => 'published'] + (array_key_exists('review_note', $record->getAttributes()) ? ['review_note' => null] : []));
                ActivityLog::record('terbitkan', $record, 'Menerbitkan: '.$record->title);
                Notification::make()->success()->title('Data diterbitkan')->send();
            });
    }

    public static function reject(): Action
    {
        return Action::make('kembalikan')->label('Kembalikan')->icon('heroicon-o-arrow-uturn-left')->color('danger')
            ->visible(fn (Model $record) => $record->status === 'review' && auth()->user()->canVerify())
            ->schema([Textarea::make('note')->label('Catatan perbaikan')->required()->rows(3)])
            ->action(function (Model $record, array $data) {
                $record->update(['status' => 'rejected'] + (array_key_exists('review_note', $record->getAttributes()) ? ['review_note' => $data['note']] : []));
                ActivityLog::record('kembalikan', $record, 'Mengembalikan: '.$record->title, ['catatan' => $data['note']]);
                Notification::make()->warning()->title('Dikembalikan ke produsen')->send();
            });
    }

    public static function statusColor(string $status): string
    {
        return ['draft' => 'gray', 'review' => 'warning', 'published' => 'success', 'rejected' => 'danger'][$status] ?? 'gray';
    }
}
