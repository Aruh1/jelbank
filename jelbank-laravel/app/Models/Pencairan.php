<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model Pencairan: mewakili tabel tb_pencairan (metode pencairan saldo).
class Pencairan extends Model
{
    protected $table = 'tb_pencairan';
    protected $primaryKey = 'id_pencairan';
    public $incrementing = true;
    public $timestamps = false;

    // Kolom yang boleh diisi lewat create() dan update()
    protected $fillable = ['id_nasabah', 'metode', 'nomor', 'status'];

    // Daftar metode yang boleh dipilih, dikelompokkan untuk <optgroup>
    public static function daftarMetode(): array
    {
        return [
            'Rekening bank' => ['Bank BCA', 'Bank BRI', 'Bank BNI', 'Bank Mandiri'],
            'E-wallet'      => ['GoPay', 'OVO', 'DANA', 'ShopeePay'],
        ];
    }

    // Semua nama metode dalam satu array datar, dipakai untuk validasi
    public static function semuaMetode(): array
    {
        return array_merge(...array_values(self::daftarMetode()));
    }

    // Satu metode dimiliki satu nasabah
    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'id_nasabah', 'id_nasabah');
    }

    // Nomor yang disamarkan: hanya 4 angka terakhir yang terlihat
    // Contoh: "1231 1231 4417" menjadi "**** **** 4417"
    protected function nomorSamar(): Attribute
    {
        return Attribute::make(get: function () {
            $nomor = (string) $this->nomor;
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
        });
    }
}
