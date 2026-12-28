<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use Illuminate\Database\Seeder;

class BeasiswaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Prestasi', 'Bantuan Biaya', 'Riset', 'Eksternal'] as $kategori) {
            Beasiswa::updateOrCreate(
                ['nama_beasiswa' => 'Beasiswa Uji ' . $kategori],
                [
                    'kategori' => $kategori,
                    'batas_waktu' => now()->addMonth(),
                    'sumber' => 'Data uji',
                    'deskripsi' => 'Deskripsi data uji.',
                    'persyaratan' => 'Mahasiswa aktif.',
                    'dokumen_dibutuhkan' => 'Transkrip nilai (PDF).',
                ]
            );
        }
    }
}
