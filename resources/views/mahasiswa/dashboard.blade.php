
@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa | BEASISWA-KU')

@section('content')

<!-- HEADER DASHBOARD -->
<section class="bg-navy relative overflow-hidden py-12">

    <div class="aurora-blob aurora-1"></div>
    <div class="aurora-blob aurora-2"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <span class="text-rose-300 text-xs font-extrabold uppercase tracking-widest">
            Dashboard Mahasiswa
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-white mt-3">
            Selamat Datang, Mahasiswa!
        </h1>

        <p class="text-slate-300 mt-3 max-w-2xl leading-relaxed">
            Pantau informasi beasiswa, lihat perkembangan pengajuan,
            dan kelola aktivitas beasiswa kamu melalui satu platform.
        </p>

    </div>

</section>


<!-- KONTEN DASHBOARD -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- RINGKASAN -->
    <div class="mb-8">

        <h2 class="text-xl font-extrabold text-navy">
            Ringkasan Aktivitas
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Informasi singkat mengenai aktivitas pengajuan beasiswa kamu.
        </p>

    </div>


    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">

        <!-- TOTAL PENGAJUAN -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div class="w-11 h-11 rounded-xl bg-rose-100 flex items-center justify-center text-xl">
                    📄
                </div>

                <span class="text-xs font-bold text-slate-400">
                    TOTAL
                </span>

            </div>

            <h3 class="text-3xl font-extrabold text-navy mt-5">
                {{ $totalPengajuan ?? 0 }}
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Total Pengajuan
            </p>

        </div>


        <!-- MENUNGGU VERIFIKASI -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">

            <div class="w-11 h-11 rounded-xl bg-amber-100 flex items-center justify-center text-xl">
                ⏳
            </div>

            <h3 class="text-3xl font-extrabold text-navy mt-5">
                {{ $menungguVerifikasi ?? 0 }}
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Menunggu Verifikasi
            </p>

        </div>


        <!-- DITERIMA -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">

            <div class="w-11 h-11 rounded-xl bg-green-100 flex items-center justify-center text-xl">
                ✓
            </div>

            <h3 class="text-3xl font-extrabold text-navy mt-5">
                {{ $diterima ?? 0 }}
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Pengajuan Diterima
            </p>

        </div>


        <!-- DITOLAK -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">

            <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center text-xl">
                ✕
            </div>

            <h3 class="text-3xl font-extrabold text-navy mt-5">
                {{ $ditolak ?? 0 }}
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Pengajuan Ditolak
            </p>

        </div>

    </div>


    <!-- AKTIVITAS DAN INFORMASI -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">

        <!-- RIWAYAT PENGAJUAN -->
        <div class="lg:col-span-2">

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">

                    <div>

                        <h2 class="text-lg font-extrabold text-navy">
                            Riwayat Pengajuan
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Pantau perkembangan pengajuan beasiswa kamu.
                        </p>

                    </div>

                    <span class="text-xs font-bold text-crimson">
                        Aktivitas Saya
                    </span>

                </div>


                <div class="p-6">

                    @forelse(($pengajuan ?? []) as $item)

                        <div class="border-b border-slate-100 last:border-0 py-5 first:pt-0">

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                                <div>

                                    <h3 class="font-bold text-navy">
                                        {{ $item->nama_beasiswa ?? 'Nama Beasiswa' }}
                                    </h3>

                                    <p class="text-xs text-slate-500 mt-2">
                                        Tanggal pengajuan:
                                        {{ $item->created_at ?? '-' }}
                                    </p>

                                </div>


                                <div>

                                    @php
                                        $status = strtolower($item->status ?? 'menunggu');
                                    @endphp

                                    @if($status == 'diterima')

                                        <span class="inline-flex px-3 py-2 rounded-full bg-green-50 text-green-700 text-xs font-bold">
                                            Diterima
                                        </span>

                                    @elseif($status == 'ditolak')

                                        <span class="inline-flex px-3 py-2 rounded-full bg-red-50 text-red-700 text-xs font-bold">
                                            Ditolak
                                        </span>

                                    @elseif($status == 'diproses')

                                        <span class="inline-flex px-3 py-2 rounded-full bg-blue-50 text-blue-700 text-xs font-bold">
                                            Sedang Diproses
                                        </span>

                                    @else

                                        <span class="inline-flex px-3 py-2 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">
                                            Menunggu Verifikasi
                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-10">

                            <div class="text-5xl mb-4">
                                📋
                            </div>

                            <h3 class="font-extrabold text-navy">
                                Belum Ada Pengajuan
                            </h3>

                            <p class="text-sm text-slate-500 mt-2 max-w-sm mx-auto">
                                Kamu belum melakukan pengajuan beasiswa.
                                Silakan lihat program beasiswa yang tersedia.
                            </p>

                            <a href="{{ route('beasiswa.index') }}"
                               class="inline-flex mt-6 px-6 py-3 rounded-xl bg-crimson text-white text-sm font-bold hover:opacity-90 transition">

                                Cari Beasiswa &rarr;

                            </a>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>


        <!-- SIDEBAR -->
        <aside class="space-y-6">

            <!-- PROFIL MAHASISWA -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">

                <h2 class="font-extrabold text-navy mb-5">
                    Profil Mahasiswa
                </h2>

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-full bg-rose-100 flex items-center justify-center text-2xl">
                        👨‍🎓
                    </div>

                    <div>

                        <h3 class="font-bold text-navy">
                            {{ auth()->user()->name ?? 'Nama Mahasiswa' }}
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            Mahasiswa Telkom University
                        </p>

                    </div>

                </div>

                <div class="border-t border-slate-100 mt-5 pt-5">

                    <p class="text-xs text-slate-400 mb-1">
                        Email
                    </p>

                    <p class="text-sm font-semibold text-navy break-all">
                        {{ auth()->user()->email ?? 'Belum tersedia' }}
                    </p>

                </div>

                <div class="border-t border-slate-100 mt-4 pt-4">

                    <p class="text-xs text-slate-400 mb-1">
                        Status Akun
                    </p>

                    <span class="inline-flex px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-bold">
                        Akun Mahasiswa
                    </span>

                </div>

            </div>


            <!-- INFORMASI -->
            <div class="bg-gradient-to-br from-rose-50 to-white rounded-3xl border border-rose-100 p-6">

                <div class="w-11 h-11 rounded-xl bg-rose-100 flex items-center justify-center text-xl mb-4">
                    💡
                </div>

                <h3 class="font-extrabold text-navy">
                    Informasi Beasiswa
                </h3>

                <p class="text-sm text-slate-600 leading-relaxed mt-3">
                    Pastikan kamu membaca seluruh persyaratan
                    dan menyiapkan dokumen sebelum mengajukan beasiswa.
                </p>

                <a href="{{ route('beasiswa.index') }}"
                   class="inline-flex mt-5 text-sm font-bold text-crimson hover:underline">

                    Lihat Beasiswa &rarr;

                </a>

            </div>

        </aside>

    </div>

</section>

@endsection
