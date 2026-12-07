<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Seeder utama. Jalankan semua seeder JELBANK sekaligus dengan: php artisan db:seed
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            JenisMinyakSeeder::class,
            NasabahSeeder::class,
            SetoranSeeder::class,
        ]);
    }
}
