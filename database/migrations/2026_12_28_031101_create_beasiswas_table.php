<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('beasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_beasiswa');
            $table->enum('kategori', [
                'Prestasi',
                'Bantuan Biaya',
                'Riset',
                'Eksternal'
            ]);
            $table->date('batas_waktu');
            $table->string('sumber');
            $table->text('deskripsi');
            $table->text('persyaratan');
            $table->text('dokumen_dibutuhkan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beasiswas');
    }
};
