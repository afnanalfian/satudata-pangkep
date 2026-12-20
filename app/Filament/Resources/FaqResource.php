<?php

namespace App\Filament\Resources;

use App\Models\Faq;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static ?string $slug = 'faq';

    protected static ?string $modelLabel = 'FAQ';

    protected static ?string $pluralModelLabel = 'Tanya jawab (FAQ)';

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('question')->label('Pertanyaan')->required()->columnSpanFull(),
            Textarea::make('answer')->label('Jawaban')->rows(4)->required()->columnSpanFull(),
            TextInput::make('group')->label('Kelompok')->default('Umum')->datalist(['Umum', 'Data', 'Layanan', 'Produsen Data']),
            Toggle::make('is_published')->label('Tampilkan')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')->label('Pertanyaan')->searchable()->weight('semibold')->wrap(),
                TextColumn::make('group')->label('Kelompok')->badge(),
                ToggleColumn::make('is_published')->label('Tampil'),
            ])
            ->reorderable('sort')->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => FaqResource\Pages\ManageFaq::route('/')];
    }
}
