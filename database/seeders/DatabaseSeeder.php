<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([MasterSeeder::class, UserSeeder::class, DatasetSeeder::class, MetadataSeeder::class, ContentSeeder::class]);
        cache()->forget('settings.all');
    }
}
