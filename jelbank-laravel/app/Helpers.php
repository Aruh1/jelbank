<?php

use Illuminate\Support\Carbon;

function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function tanggalIndo($tanggal): string
{
    return Carbon::parse($tanggal)->locale('id')->translatedFormat('d M Y');
}

function formatLiter($angka): string
{
    $teks = rtrim(rtrim(number_format((float) $angka, 2, '.', ''), '0'), '.');
    return str_replace('.', ',', $teks);
}

function maskNomor($nomor): string
{
    $nomor = (string) $nomor;
    $sisa = 4;
    $hasil = '';

    for ($i = strlen($nomor) - 1; $i >= 0; $i--) {
        $karakter = $nomor[$i];
        if (ctype_digit($karakter)) {
            if ($sisa > 0) {
                $sisa--;
            } else {
                $karakter = '*';
            }
        }
        $hasil = $karakter . $hasil;
    }

    return $hasil;
}
