<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Variabel & indikator mengikuti hak atas kegiatan induknya. */
class ChildDataPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Model $record): bool
    {
        return $user->canViewAll() || $user->ownsOrganization($record->activity?->organization_id);
    }

    public function create(User $user): bool
    {
        return $user->canEditData();
    }

    public function update(User $user, Model $record): bool
    {
        return $user->canEditData() && $user->ownsOrganization($record->activity?->organization_id);
    }

    public function delete(User $user, Model $record): bool
    {
        return $this->update($user, $record);
    }

    public function deleteAny(User $user): bool
    {
        return $user->isWalidata();
    }
}
