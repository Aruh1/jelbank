<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration: membuat tabel tb_pencairan (metode pencairan saldo milik nasabah).
// Strukturnya sama dengan tb_pencairan di database native tb_jelbank,
// ditambah foreign key ke tb_nasabah.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pencairan', function (Blueprint $table) {
            $table->id('id_pencairan');
            $table->foreignId('id_nasabah')
                ->constrained('tb_nasabah', 'id_nasabah')
                ->cascadeOnDelete();
            $table->string('metode', 30);
            $table->string('nomor', 30);
            $table->string('status', 20)->default('Aktif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pencairan');
    }
};
