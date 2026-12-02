<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration: membuat tabel tb_nasabah (data akun nasabah JELBANK).
// Strukturnya sama dengan tb_nasabah di database native tb_jelbank.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_nasabah', function (Blueprint $table) {
            $table->id('id_nasabah');
            $table->string('nama', 50);
            $table->string('email', 50)->unique();
            $table->string('password');
            $table->string('no_hp', 20)->nullable();
            $table->integer('saldo')->default(0);
            $table->date('tgl_daftar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_nasabah');
    }
};
