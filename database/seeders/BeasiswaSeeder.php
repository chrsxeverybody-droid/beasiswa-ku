<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use Illuminate\Database\Seeder;

class BeasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_beasiswa' => 'Beasiswa Unggulan Telkom University',
                'kategori' => 'Prestasi',
                'batas_waktu' => '2027-02-28',
                'sumber' => 'Yayasan Pendidikan Telkom',
                'deskripsi' => 'Pembebasan biaya pendidikan penuh bagi mahasiswa berprestasi akademik maupun non-akademik tingkat nasional/internasional.',
                'persyaratan' => 'Mahasiswa aktif min. semester 2, IPK min. 3.50, melampirkan sertifikat prestasi.',
                'dokumen_dibutuhkan' => 'KTM, Transkrip Nilai, Sertifikat Prestasi (PDF)',
            ],
            [
                'nama_beasiswa' => 'Beasiswa KIP-Kuliah Kemendikbudristek',
                'kategori' => 'Bantuan Biaya',
                'batas_waktu' => '2027-01-31',
                'sumber' => 'Kemendikbudristek RI',
                'deskripsi' => 'Program bantuan biaya kuliah dan tunjangan hidup bulanan dari pemerintah bagi mahasiswa berpotensi akademik baik.',
                'persyaratan' => 'Memiliki kartu KIP/terdaftar DTKS, tidak sedang menerima beasiswa serupa.',
                'dokumen_dibutuhkan' => 'Kartu KIP / SKTM, KK, KTM, Rekening Listrik (PDF)',
            ],
            [
                'nama_beasiswa' => 'Beasiswa Riset & Inovasi Digital',
                'kategori' => 'Riset',
                'batas_waktu' => '2027-03-15',
                'sumber' => 'LPPM Telkom University Surabaya',
                'deskripsi' => 'Pendanaan penelitian skripsi dan proyek teknologi AI, IoT, atau Cyber Security bagi mahasiswa tingkat akhir.',
                'persyaratan' => 'Mahasiswa semester 5-7, memiliki proposal riset yang disetujui dosen pembimbing.',
                'dokumen_dibutuhkan' => 'Proposal Riset, Surat Persetujuan Dosen, Transkrip (PDF)',
            ],
            [
                'nama_beasiswa' => 'Generasi Baru Indonesia (GenBI) BI',
                'kategori' => 'Eksternal',
                'batas_waktu' => '2027-02-15',
                'sumber' => 'Bank Indonesia Jawa Timur',
                'deskripsi' => 'Beasiswa dari Bank Indonesia lengkap dengan program pelatihan kepemimpinan dan komunitas sosial mahasiswa.',
                'persyaratan' => 'Minimal semester 3, IPK min. 3.25, aktif organisasi kampus.',
                'dokumen_dibutuhkan' => 'CV, Motivation Letter, Transkrip, Surat Rekomendasi (PDF)',
            ],
            [
                'nama_beasiswa' => 'Djarum Beasiswa Plus 2027',
                'kategori' => 'Eksternal',
                'batas_waktu' => '2027-04-10',
                'sumber' => 'Djarum Foundation',
                'deskripsi' => 'Beasiswa prestasi disertai soft skill training eksklusif selama 1 tahun bagi mahasiswa semester 4.',
                'persyaratan' => 'IPK min. 3.20 pada semester 3, aktif berorganisasi.',
                'dokumen_dibutuhkan' => 'KTM, Transkrip Nilai, Surat Aktif Organisasi (PDF)',
            ],
            [
                'nama_beasiswa' => 'Beasiswa Bantuan UKT Mahasiswa',
                'kategori' => 'Bantuan Biaya',
                'batas_waktu' => '2027-01-25',
                'sumber' => 'Kemahasiswaan Telkom University Surabaya',
                'deskripsi' => 'Keringanan biaya UKT bagi mahasiswa yang mengalami kendala finansial keluarga sementara.',
                'persyaratan' => 'Mahasiswa aktif, melampirkan surat keterangan kondisi ekonomi terbaru.',
                'dokumen_dibutuhkan' => 'Surat Permohonan, Surat Keterangan Orang Tua, KTM (PDF)',
            ],
        ];

        foreach ($data as $item) {
            Beasiswa::updateOrCreate(['nama_beasiswa' => $item['nama_beasiswa']], $item);
        }
    }
}
