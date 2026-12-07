<?php

namespace App\Models;

use App\Support\Format;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model Setoran: mewakili tabel tb_setoran (riwayat setoran minyak jelantah).
class Setoran extends Model
{
    protected $table = 'tb_setoran';
    protected $primaryKey = 'id_setoran';
    public $incrementing = true;
    public $timestamps = false;

    // Kolom yang boleh diisi lewat create() dan update()
    protected $fillable = [
        'id_nasabah', 'id_jenis', 'no_transaksi', 'volume', 'saldo_masuk', 'tanggal', 'status',
    ];

    protected $casts = [
        'volume'      => 'float',
        'saldo_masuk' => 'integer',
        'tanggal'     => 'date',
    ];

    // Satu setoran dimiliki satu nasabah
    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class, 'id_nasabah', 'id_nasabah');
    }

    // Satu setoran memakai satu jenis minyak
    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisMinyak::class, 'id_jenis', 'id_jenis');
    }

    // Nama jenis minyak, atau "-" kalau jenisnya sudah tidak ada
    protected function namaJenis(): Attribute
    {
        return Attribute::make(get: fn () => $this->jenis?->nama_jenis ?? '-');
    }

    // Harga per liter yang berlaku saat setoran dihitung (saldo masuk dibagi volume)
    protected function hargaLiter(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->volume > 0 ? (int) round($this->saldo_masuk / $this->volume) : 0
        );
    }

    // Tanggal tampilan, contoh: "26 Sep 2026"
    protected function tanggalIndo(): Attribute
    {
        return Attribute::make(get: fn () => Format::tanggalIndo($this->tanggal));
    }

    // Volume tampilan tanpa nol di belakang koma, contoh: "2,5"
    protected function volumeTeks(): Attribute
    {
        return Attribute::make(get: fn () => Format::liter($this->volume));
    }

    // Volume untuk kolom input number (desimal memakai titik), contoh: "2.5"
    protected function volumeInput(): Attribute
    {
        return Attribute::make(get: fn () => str_replace(',', '.', Format::liter($this->volume)));
    }

    protected function saldoRupiah(): Attribute
    {
        return Attribute::make(get: fn () => Format::rupiah($this->saldo_masuk));
    }

    protected function hargaLiterRupiah(): Attribute
    {
        return Attribute::make(get: fn () => Format::rupiah($this->harga_liter));
    }
}
