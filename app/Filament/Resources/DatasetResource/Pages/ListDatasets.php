<?php

namespace App\Filament\Resources\DatasetResource\Pages;

use App\Filament\Resources\DatasetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListDatasets extends ListRecords
{
    protected static string $resource = DatasetResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua'),
            'review' => Tab::make('Menunggu verifikasi')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'review'))
                ->badge(fn () => DatasetResource::getEloquentQuery()->where('status', 'review')->count() ?: null)->badgeColor('warning'),
            'draft' => Tab::make('Draf & perbaikan')->modifyQueryUsing(fn (Builder $q) => $q->whereIn('status', ['draft', 'rejected'])),
            'prioritas' => Tab::make('Data prioritas')->modifyQueryUsing(fn (Builder $q) => $q->where('nature', 'prioritas')),
            'belum' => Tab::make('Belum tersedia')->modifyQueryUsing(fn (Builder $q) => $q->where('is_available', false)),
        ];
    }
}
