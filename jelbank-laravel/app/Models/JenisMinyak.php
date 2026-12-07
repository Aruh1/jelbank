<?php

namespace App\Models;

use App\Support\Format;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model JenisMinyak: mewakili tabel tb_jenis_minyak (jenis minyak dan harga per liter).
class JenisMinyak extends Model
{
    protected $table = 'tb_jenis_minyak';
    protected $primaryKey = 'id_jenis';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = ['nama_jenis', 'harga_per_liter'];

    // Satu jenis minyak dipakai banyak setoran
    public function setoran(): HasMany
    {
        return $this->hasMany(Setoran::class, 'id_jenis', 'id_jenis');
    }

    // Harga per liter dalam format rupiah, contoh: "Rp 3.000"
    protected function hargaRupiah(): Attribute
    {
        return Attribute::make(get: fn () => Format::rupiah($this->harga_per_liter));
    }
}
