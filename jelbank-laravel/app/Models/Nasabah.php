<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

// Model Nasabah: mewakili tabel tb_nasabah.
// Dibuat turunan Authenticatable supaya dipakai Laravel untuk login (Auth).
class Nasabah extends Authenticatable
{
    protected $table = 'tb_nasabah';
    protected $primaryKey = 'id_nasabah';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = ['nama', 'email', 'password', 'no_hp', 'saldo', 'tgl_daftar'];

    protected $hidden = ['password'];

    // Kata sandi otomatis di-hash saat diisi
    protected $casts = [
        'password' => 'hashed',
        'tgl_daftar' => 'date',
    ];

    // Satu nasabah punya banyak metode pencairan
    public function pencairan(): HasMany
    {
        return $this->hasMany(Pencairan::class, 'id_nasabah', 'id_nasabah');
    }

    // Satu nasabah punya banyak setoran
    public function setoran(): HasMany
    {
        return $this->hasMany(Setoran::class, 'id_nasabah', 'id_nasabah');
    }

    // Inisial nama untuk lingkaran avatar, contoh: "Siti Aminah" menjadi "SA"
    protected function inisial(): Attribute
    {
        return Attribute::make(get: function () {
            $kata = preg_split('/\s+/', trim((string) $this->nama), -1, PREG_SPLIT_NO_EMPTY);
            if (!$kata) {
                return '?';
            }
            if (count($kata) === 1) {
                return strtoupper(substr($kata[0], 0, 2));
            }
            return strtoupper(substr($kata[0], 0, 1) . substr($kata[1], 0, 1));
        });
    }
}
