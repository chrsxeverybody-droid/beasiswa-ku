
@extends('layouts.app')

@section('title', 'Detail Beasiswa | BEASISWA-KU')

@section('content')

<!-- HERO DETAIL -->
<section class="bg-navy relative overflow-hidden py-14">

    <div class="aurora-blob aurora-1"></div>
    <div class="aurora-blob aurora-2"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <a href="{{ route('beasiswa.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-300 hover:text-white mb-8">

            &larr; Kembali ke Katalog Beasiswa

        </a>

        <div class="max-w-3xl">

            <span class="inline-flex px-4 py-2 rounded-full bg-rose-500/15 border border-rose-300/20 text-rose-200 text-xs font-bold uppercase tracking-wider">

                Informasi Beasiswa

            </span>

            <h1 class="text-3xl sm:text-4xl font-extrabold text-white mt-5 leading-tight">

                {{ $beasiswa->nama ?? 'Detail Program Beasiswa' }}

            </h1>

            <p class="text-slate-300 mt-4 leading-relaxed">

                Pelajari informasi, persyaratan, dan ketentuan
                program beasiswa sebelum melakukan pengajuan.

            </p>

        </div>

    </div>

</section>


<!-- DETAIL CONTENT -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- INFORMASI UTAMA -->
        <div class="lg:col-span-2 space-y-7">

            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">

                <div class="flex flex-wrap items-center gap-3 mb-6">

                    <span class="px-3 py-1.5 rounded-full bg-crimson-soft text-crimson text-xs font-bold">

                        {{ $beasiswa->kategori ?? 'Kategori Beasiswa' }}

                    </span>

                    <span class="px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-bold">

                        Informasi Program

                    </span>

                </div>

                <h2 class="text-xl font-extrabold text-navy mb-4">

                    Deskripsi Beasiswa

                </h2>

                <p class="text-sm text-slate-600 leading-7">

                    {{ $beasiswa->deskripsi ?? 'Informasi deskripsi beasiswa akan ditampilkan setelah data program tersedia dari database.' }}

                </p>

                <div class="border-t border-slate-100 mt-7 pt-6">

                    <h3 class="font-extrabold text-navy mb-3">

                        Informasi Penyelenggara

                    </h3>

                    <p class="text-sm text-slate-600">

                        {{ $beasiswa->sumber ?? 'Belum tersedia' }}

                    </p>

                </div>

            </div>


            <!-- PERSYARATAN -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">

                <h2 class="text-xl font-extrabold text-navy mb-5">

                    Persyaratan Beasiswa

                </h2>

                @if(isset($beasiswa) && !empty($beasiswa->persyaratan))

                    <div class="text-sm text-slate-600 leading-7 whitespace-pre-line">

                        {{ $beasiswa->persyaratan }}

                    </div>

                @else

                    <ul class="space-y-4 text-sm text-slate-600">

                        <li class="flex gap-3">

                            <span class="text-crimson font-bold">01.</span>

                            Mahasiswa aktif Telkom University Surabaya.

                        </li>

                        <li class="flex gap-3">

                            <span class="text-crimson font-bold">02.</span>

                            Memenuhi ketentuan akademik sesuai program beasiswa.

                        </li>

                        <li class="flex gap-3">

                            <span class="text-crimson font-bold">03.</span>

                            Menyiapkan dokumen pendukung sesuai persyaratan.

                        </li>

                        <li class="flex gap-3">

                            <span class="text-crimson font-bold">04.</span>

                            Mengikuti seluruh tahapan seleksi yang ditentukan.

                        </li>

                    </ul>

                    <p class="text-xs text-slate-400 mt-5">

                        *Persyaratan di atas merupakan informasi sementara.
                        Ketentuan resmi mengikuti data dari penyelenggara.

                    </p>

                @endif

            </div>


            <!-- DOKUMEN -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">

                <h2 class="text-xl font-extrabold text-navy mb-4">

                    Dokumen yang Perlu Disiapkan

                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="flex items-center gap-3 bg-slate-50 rounded-xl p-4">

                        <div class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center text-crimson font-bold">

                            PDF

                        </div>

                        <div>

                            <p class="text-sm font-bold text-navy">
                                Kartu Tanda Mahasiswa
                            </p>

                            <p class="text-xs text-slate-500">
                                KTM aktif
                            </p>

                        </div>

                    </div>

                    <div class="flex items-center gap-3 bg-slate-50 rounded-xl p-4">

                        <div class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center text-crimson font-bold">

                            PDF

                        </div>

                        <div>

                            <p class="text-sm font-bold text-navy">
                                Transkrip Nilai
                            </p>

                            <p class="text-xs text-slate-500">
                                Nilai akademik
                            </p>

                        </div>

                    </div>

                    <div class="flex items-center gap-3 bg-slate-50 rounded-xl p-4">

                        <div class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center text-crimson font-bold">

                            PDF

                        </div>

                        <div>

                            <p class="text-sm font-bold text-navy">
                                Kartu Keluarga
                            </p>

                            <p class="text-xs text-slate-500">
                                Identitas keluarga
                            </p>

                        </div>

                    </div>

                    <div class="flex items-center gap-3 bg-slate-50 rounded-xl p-4">

                        <div class="w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center text-crimson font-bold">

                            PDF

                        </div>

                        <div>

                            <p class="text-sm font-bold text-navy">
                                Dokumen Pendukung
                            </p>

                            <p class="text-xs text-slate-500">
                                Sesuai ketentuan
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- SIDEBAR INFORMASI -->
        <aside class="lg:col-span-1">

            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-soft sticky top-28">

                <h2 class="text-lg font-extrabold text-navy mb-6">

                    Informasi Program

                </h2>

                <div class="space-y-5">

                    <div>

                        <p class="text-xs text-slate-400 font-semibold mb-1">
                            Penyelenggara
                        </p>

                        <p class="text-sm font-bold text-navy">
                            {{ $beasiswa->sumber ?? 'Belum tersedia' }}
                        </p>

                    </div>

                    <div class="border-t border-slate-100 pt-4">

                        <p class="text-xs text-slate-400 font-semibold mb-1">
                            Kategori
                        </p>

                        <p class="text-sm font-bold text-navy">
                            {{ $beasiswa->kategori ?? 'Belum tersedia' }}
                        </p>

                    </div>

                    <div class="border-t border-slate-100 pt-4">

                        <p class="text-xs text-slate-400 font-semibold mb-1">
                            Batas Pendaftaran
                        </p>

                        <p class="text-sm font-bold text-navy">
                            {{ $beasiswa->deadline ?? 'Belum tersedia' }}
                        </p>

                    </div>

                    <div class="border-t border-slate-100 pt-4">

                        <p class="text-xs text-slate-400 font-semibold mb-1">
                            Status
                        </p>

                        <span class="inline-flex px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-bold">

                            {{ $beasiswa->status ?? 'Informasi tersedia' }}

                        </span>

                    </div>

                </div>


                <div class="border-t border-slate-100 mt-7 pt-6">

                    <a href="{{ route('login') }}"
                       class="block w-full text-center rounded-xl bg-gradient-to-r from-crimson-light to-crimson-dark text-white py-3.5 font-bold text-sm shadow-crimson hover:opacity-90 transition">

                        Login untuk Mengajukan &rarr;

                    </a>

                    <p class="text-xs text-center text-slate-400 mt-4 leading-relaxed">

                        Silakan login menggunakan akun mahasiswa
                        untuk melanjutkan proses pengajuan beasiswa.

                    </p>

                </div>

            </div>

        </aside>

    </div>

</section>

@endsection
