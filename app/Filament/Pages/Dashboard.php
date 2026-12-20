<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dasbor';

    public function getSubheading(): ?string
    {
        $u = auth()->user();

        return 'Selamat datang, '.$u->name.' · '.$u->role_label.($u->organization ? ' · '.$u->organization->name : '');
    }

    public function getColumns(): int|array
    {
        return ['md' => 2, 'xl' => 3];
    }
}
