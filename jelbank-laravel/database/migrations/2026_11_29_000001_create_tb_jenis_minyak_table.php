<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_jenis_minyak', function (Blueprint $table) {
            $table->id('id_jenis');
            $table->string('nama_jenis', 50);
            $table->integer('harga_per_liter');
        });

        DB::table('tb_jenis_minyak')->insert([
            ['nama_jenis' => 'Jelantah bersih', 'harga_per_liter' => 3000],
            ['nama_jenis' => 'Jelantah bercampur air', 'harga_per_liter' => 2000],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_jenis_minyak');
    }
};
