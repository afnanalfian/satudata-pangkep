<?php

namespace App\Policies;

use App\Models\User;

/** Master & konten portal (OPD, sektor, publikasi, integrasi, rencana aksi, halaman, FAQ, permintaan data). */
class WalidataPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canViewAll();
    }

    public function view(User $user): bool
    {
        return $user->canViewAll();
    }

    public function create(User $user): bool
    {
        return $user->isWalidata();
    }

    public function update(User $user): bool
    {
        return $user->isWalidata();
    }

    public function delete(User $user): bool
    {
        return $user->isWalidata();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isWalidata();
    }
}
