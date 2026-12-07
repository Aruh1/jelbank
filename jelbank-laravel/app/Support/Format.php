<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

// Fungsi format tampilan yang dipakai di banyak view dan PDF.
// Pengganti rupiah(), formatLiter(), dan tanggalIndo() di helper.php versi PHP native.
class Format
{
    // 46000 menjadi "Rp 46.000"
    public static function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }

    // 3.00 menjadi "3" dan 2.50 menjadi "2,5"
    public static function liter($angka): string
    {
        $teks = rtrim(rtrim(number_format((float) $angka, 2, '.', ''), '0'), '.');

        return str_replace('.', ',', $teks);
    }

    // "2026-09-26" menjadi "26 Sep 2026"
    public static function tanggalIndo($tanggal): string
    {
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $waktu = $tanggal instanceof CarbonInterface ? $tanggal : Carbon::parse($tanggal);

        return $waktu->format('d') . ' ' . $bulan[$waktu->month - 1] . ' ' . $waktu->format('Y');
    }
}
