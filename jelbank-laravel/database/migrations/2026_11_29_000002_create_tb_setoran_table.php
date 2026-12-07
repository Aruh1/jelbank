<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_setoran', function (Blueprint $table) {
            $table->id('id_setoran');
            $table->foreignId('id_nasabah')->constrained('tb_nasabah', 'id_nasabah');
            $table->foreignId('id_jenis')->constrained('tb_jenis_minyak', 'id_jenis');
            $table->string('no_transaksi', 20)->unique();
            $table->decimal('volume', 6, 2);
            $table->integer('saldo_masuk');
            $table->date('tanggal');
            $table->string('status', 20)->default('Berhasil');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_setoran');
    }
};
