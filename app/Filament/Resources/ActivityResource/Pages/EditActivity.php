<?php

namespace App\Filament\Resources\ActivityResource\Pages;

use App\Filament\Resources\ActivityResource;
use App\Filament\Support\Workflow;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditActivity extends EditRecord
{
    protected static string $resource = ActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [Workflow::submit()->record($this->getRecord()), Workflow::approve()->record($this->getRecord()), Workflow::reject()->record($this->getRecord()), DeleteAction::make()];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($org = auth()->user()->scopedOrganizationId()) {
            $data['organization_id'] = $org;
        }

        return $data;
    }
}
