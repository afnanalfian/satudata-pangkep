<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Dataset & metadata kegiatan: produsen hanya mengelola milik OPD-nya,
 * walidata/super admin semua, pembina & pimpinan membaca (pembina bisa verifikasi lewat aksi khusus).
 */
class DataPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Model $record): bool
    {
        return $user->canViewAll() || $user->ownsOrganization($record->organization_id);
    }

    public function create(User $user): bool
    {
        return $user->canEditData();
    }

    public function update(User $user, Model $record): bool
    {
        return $user->canEditData() && $user->ownsOrganization($record->organization_id);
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
