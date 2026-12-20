<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DatasetResource;
use App\Models\Activity;
use App\Models\DataRequest;
use App\Models\Dataset;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DataStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $user = auth()->user();
        $org = $user->scopedOrganizationId();
        $ds = fn () => Dataset::query()->when($org, fn ($q) => $q->where('organization_id', $org));

        $total = $ds()->count();
        $published = $ds()->where('status', 'published')->count();
        $prio = $ds()->where('nature', 'prioritas')->count();
        $prioAvail = $ds()->where('nature', 'prioritas')->where('is_available', true)->count();
        $review = $ds()->where('status', 'review')->count();

        return [
            Stat::make($org ? 'Dataset OPD saya' : 'Total dataset', number_format($total, 0, ',', '.'))
                ->description($published.' terbit di portal')->descriptionIcon('heroicon-m-globe-alt')->color('primary')
                ->chart(collect(range(5, 0))->map(fn ($m) => $ds()->where('created_at', '<=', now()->subMonths($m))->count())->all()),
            Stat::make('Data prioritas terisi', $prio ? round($prioAvail / $prio * 100).'%' : '–')
                ->description($prioAvail.' dari '.$prio.' data prioritas')->descriptionIcon('heroicon-m-flag')
                ->color($prio && $prioAvail / $prio >= .9 ? 'success' : 'warning'),
            Stat::make('Menunggu verifikasi', $review)
                ->description($user->canVerify() ? 'Perlu diperiksa' : 'Diajukan ke walidata')->descriptionIcon('heroicon-m-clock')
                ->color($review ? 'warning' : 'success')
                ->url(DatasetResource::getUrl('index', ['tab' => 'review'])),
            $org
                ? Stat::make('Metadata kegiatan', Activity::where('organization_id', $org)->count())->description('Kegiatan statistik OPD')->descriptionIcon('heroicon-m-document-magnifying-glass')->color('info')
                : Stat::make('Permintaan data baru', DataRequest::where('status', 'baru')->count())->description(DataRequest::where('status', 'diproses')->count().' sedang diproses')->descriptionIcon('heroicon-m-inbox-arrow-down')->color('info'),
        ];
    }
}
