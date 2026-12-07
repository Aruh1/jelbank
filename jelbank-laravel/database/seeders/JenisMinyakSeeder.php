<?php

namespace Database\Seeders;

use App\Models\JenisMinyak;
use Illuminate\Database\Seeder;

// Seeder: mengisi dua jenis minyak dan harga per liter.
// Jalankan dengan: php artisan db:seed --class=JenisMinyakSeeder
class JenisMinyakSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate: kalau jenisnya sudah ada, harganya tidak ditimpa
        JenisMinyak::firstOrCreate(['nama_jenis' => 'Jelantah bersih'], ['harga_per_liter' => 3000]);
        JenisMinyak::firstOrCreate(['nama_jenis' => 'Jelantah bercampur air'], ['harga_per_liter' => 2000]);
    }
}
