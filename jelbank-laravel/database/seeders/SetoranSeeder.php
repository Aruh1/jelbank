<?php

namespace Database\Seeders;

use App\Models\JenisMinyak;
use App\Models\Nasabah;
use Illuminate\Database\Seeder;

// Seeder: mengisi lima setoran contoh milik Siti Aminah.
// Total saldo masuknya Rp 46.000, sama dengan saldo awal Siti di NasabahSeeder.
// Jalankan dengan: php artisan db:seed --class=SetoranSeeder
class SetoranSeeder extends Seeder
{
    public function run(): void
    {
        $siti = Nasabah::where('email', 'siti.aminah@email.com')->first();
        $bersih = JenisMinyak::where('nama_jenis', 'Jelantah bersih')->first();
        $campur = JenisMinyak::where('nama_jenis', 'Jelantah bercampur air')->first();

        // Seeder ini butuh akun Siti dan kedua jenis minyak. Jalankan seeder lain dulu kalau belum ada.
        if (!$siti || !$bersih || !$campur) {
            $this->command?->warn('Jalankan JenisMinyakSeeder dan NasabahSeeder dulu.');
            return;
        }

        $contoh = [
            ['JB-260926-0318', $bersih, 3, 9000, '2026-09-26'],
            ['JB-260919-0274', $campur, 2, 4000, '2026-09-19'],
            ['JB-260912-0221', $bersih, 4, 12000, '2026-09-12'],
            ['JB-260905-0163', $bersih, 5, 15000, '2026-09-05'],
            ['JB-260829-0107', $bersih, 2, 6000, '2026-08-29'],
        ];

        foreach ($contoh as [$nomor, $jenis, $volume, $saldoMasuk, $tanggal]) {
            $siti->setoran()->firstOrCreate(
                ['no_transaksi' => $nomor],
                [
                    'id_jenis'    => $jenis->id_jenis,
                    'volume'      => $volume,
                    'saldo_masuk' => $saldoMasuk,
                    'tanggal'     => $tanggal,
                    'status'      => 'Berhasil',
                ]
            );
        }
    }
}
