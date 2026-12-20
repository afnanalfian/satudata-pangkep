<?php

namespace App\Filament\Resources\ActivityResource\Pages;

use App\Filament\Resources\ActivityResource;
use Filament\Resources\Pages\CreateRecord;

class CreateActivity extends CreateRecord
{
    protected static string $resource = ActivityResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();
        if ($user->scopedOrganizationId()) {
            $data['organization_id'] = $user->scopedOrganizationId();
        }
        if (! $user->isWalidata()) {
            $data['status'] = 'draft';
        }

        return $data;
    }
}
