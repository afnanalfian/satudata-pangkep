<?php

namespace App\Filament\Widgets;

use App\Support\Stats;
use Filament\Widgets\ChartWidget;

class SectorChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = ['md' => 2, 'xl' => 2];

    protected ?string $heading = 'Dataset terbit per kategori sektoral';

    protected ?string $maxHeight = '280px';

    public static function canView(): bool
    {
        return auth()->user()?->canViewAll() ?? false;
    }

    protected function getData(): array
    {
        $s = Stats::sectors();

        return [
            'datasets' => [
                ['label' => 'Prioritas', 'data' => array_column($s, 'prioritas'), 'backgroundColor' => '#f26b4b', 'borderRadius' => 4],
                ['label' => 'Non prioritas', 'data' => array_column($s, 'non_prioritas'), 'backgroundColor' => '#2f4bff', 'borderRadius' => 4],
            ],
            'labels' => array_column($s, 'code'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
