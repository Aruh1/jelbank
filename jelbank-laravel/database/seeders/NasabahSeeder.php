<?php

namespace Database\Seeders;

use App\Models\Nasabah;
use Illuminate\Database\Seeder;

// Seeder: mengisi akun contoh dan dua metode pencairan.
// Jalankan dengan: php artisan db:seed --class=NasabahSeeder
class NasabahSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate: kalau akun sudah ada, saldo dan datanya tidak ditimpa lagi.
        // Kata sandi diisi apa adanya, cast "hashed" di model Nasabah yang mengubahnya jadi hash.
        $siti = Nasabah::firstOrCreate(
            ['email' => 'siti.aminah@email.com'],
            [
                'nama'       => 'Siti Aminah',
                'password'   => 'rahasia123',
                'no_hp'      => '081234567801',
                'saldo'      => 46000,
                'tgl_daftar' => '2026-09-01',
            ]
        );

        $siti->pencairan()->firstOrCreate(
            ['metode' => 'Bank BCA', 'nomor' => '1231 1231 4417'],
            ['status' => 'Utama']
        );

        $siti->pencairan()->firstOrCreate(
            ['metode' => 'GoPay', 'nomor' => '0812-1234-5678'],
            ['status' => 'Aktif']
        );
    }
}
