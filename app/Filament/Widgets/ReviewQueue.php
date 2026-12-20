<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DatasetResource;
use App\Filament\Support\Workflow;
use App\Models\Dataset;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** Antrean verifikasi (walidata/pembina) atau data yang perlu diperbaiki (produsen). */
class ReviewQueue extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = ['md' => 2, 'xl' => 1];

    public function table(Table $table): Table
    {
        $user = auth()->user();
        $verifier = $user->canVerify();

        return $table
            ->heading($verifier ? 'Antrean verifikasi' : 'Perlu tindakan Anda')
            ->query(DatasetResource::getEloquentQuery()->with('organization:id,short')
                ->whereIn('status', $verifier ? ['review'] : ['draft', 'rejected'])->latest('updated_at'))
            ->columns([
                TextColumn::make('title')->label('Dataset')->wrap()->weight('semibold')->description(fn (Dataset $r) => $r->organization?->short),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => Dataset::STATUSES[$state])->color(fn ($state) => Workflow::statusColor($state)),
            ])
            ->recordActions([
                Action::make('buka')->label('Buka')->url(fn (Dataset $r) => DatasetResource::getUrl('edit', ['record' => $r])),
            ])
            ->emptyStateHeading($verifier ? 'Tidak ada antrean' : 'Semua beres')
            ->emptyStateDescription($verifier ? 'Belum ada data yang diajukan produsen.' : 'Tidak ada draf atau data yang dikembalikan.')
            ->paginated([5]);
    }
}
