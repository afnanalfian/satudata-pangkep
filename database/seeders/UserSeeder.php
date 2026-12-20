<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $o = Organization::pluck('id', 'short');
        foreach ([
            ['Super Admin Satu Data', 'superadmin', 'super_admin', null, 'Administrator Sistem'],
            ['Walidata Diskominfo SP', 'walidata', 'walidata', 'DISKOMINFO', 'Pranata Komputer / Statistisi'],
            ['Pembina Data BPS', 'pembina', 'pembina', null, 'Statistisi BPS Kabupaten Pangkep'],
            ['Operator Dinas Kesehatan', 'dinkes', 'produsen', 'DINKES', 'Operator Data'],
            ['Operator Disdikbud', 'disdikbud', 'produsen', 'DISDIKBUD', 'Operator Data'],
            ['Operator Disdukcapil', 'disdukcapil', 'produsen', 'DISDUKCAPIL', 'Operator Data'],
            ['Pimpinan Daerah', 'pimpinan', 'pimpinan', null, 'Sekretaris Daerah'],
        ] as [$name, $user, $role, $org, $jab]) {
            User::create([
                'name' => $name, 'email' => $user.'@satudata.pangkepkab.go.id', 'password' => 'password', 'role' => $role,
                'organization_id' => $org ? $o[$org] : null, 'jabatan' => $jab, 'email_verified_at' => now(),
            ]);
        }
    }
}
