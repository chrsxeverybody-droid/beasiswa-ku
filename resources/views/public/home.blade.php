
@extends('layouts.app')

@section('title', 'Beranda | BEASISWA-KU')

@section('content')

<!-- HERO BANNER -->
<section class="aurora-bg min-h-[540px] flex items-center relative">

    <div class="aurora-blob aurora-1"></div>
    <div class="aurora-blob aurora-2"></div>
    <div class="aurora-blob aurora-3"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 relative z-10 w-full">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-7 text-center lg:text-left space-y-6">

                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 backdrop-blur-md text-rose-200 text-xs font-bold uppercase tracking-wider">

                    <span class="w-2 h-2 rounded-full bg-crimson-light animate-ping"></span>

                    Portal Beasiswa Resmi &bull; SDG 4 Quality Education

                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-white leading-[1.15] tracking-tight">

                    Temukan & Ajukan

                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-300 via-rose-100 to-white">
                        Beasiswa Impianmu
                    </span>

                    di Telkom University Surabaya

                </h1>

                <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl mx-auto lg:mx-0">

                    Satu platform terpusat untuk mencari informasi,
                    memeriksa persyaratan, mengunggah dokumen PDF,
                    dan memantau status pengajuan beasiswa secara transparan.

                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-1">

                    <a href="{{ route('beasiswa.index') }}"
                       class="btn-shimmer w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-gradient-to-r from-crimson-light via-crimson to-crimson-dark text-white font-bold text-sm shadow-crimson hover:-translate-y-0.5 transition-all text-center">

                        Lihat Semua Beasiswa &rarr;

                    </a>

                    <a href="{{ route('login') }}"
                       class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 backdrop-blur-md text-white font-bold text-sm transition-all text-center">

                        Login / Daftar Mahasiswa

                    </a>

                </div>

            </div>

            <!-- STATISTIK -->
            <div class="lg:col-span-5 grid grid-cols-2 gap-4">

                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-6 text-white">

                    <p class="font-heading font-extrabold text-3xl sm:text-4xl text-rose-200">
                        {{ $jumlahBeasiswa ?? 6 }}
                    </p>

                    <p class="text-xs sm:text-sm text-slate-300 mt-1">
                        Program Beasiswa Aktif
                    </p>

                </div>

                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-6 text-white">

                    <p class="font-heading font-extrabold text-3xl sm:text-4xl text-white">
                        95%
                    </p>

                    <p class="text-xs sm:text-sm text-slate-300 mt-1">
                        Kemudahan Akses
                    </p>

                </div>

                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-6 text-white col-span-2 flex items-center justify-between">

                    <div>

                        <p class="text-xs uppercase tracking-widest text-rose-200 font-bold">
                            Transparansi Penuh
                        </p>

                        <p class="font-heading font-bold text-lg mt-0.5">
                            5 Tahap Status Verifikasi
                        </p>

                    </div>

                    <div class="w-12 h-12 rounded-2xl bg-crimson-light/30 border border-rose-300/30 flex items-center justify-center shrink-0">

                        <svg class="w-6 h-6 text-rose-100"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- MARQUEE MITRA BEASISWA -->
<section class="bg-navy-slate border-y border-white/10 py-4 overflow-hidden">

    <div class="marquee-track flex items-center gap-12 text-slate-300 text-xs sm:text-sm font-bold tracking-widest uppercase">

        <span>&bull; Yayasan Pendidikan Telkom</span>
        <span>&bull; Kemendikbudristek KIP-K</span>
        <span>&bull; Telkom Indonesia Group</span>
        <span>&bull; Bank Indonesia GenBI</span>
        <span>&bull; Djarum Beasiswa Plus</span>
        <span>&bull; Pertamina Foundation</span>

        <span>&bull; Yayasan Pendidikan Telkom</span>
        <span>&bull; Kemendikbudristek KIP-K</span>
        <span>&bull; Telkom Indonesia Group</span>
        <span>&bull; Bank Indonesia GenBI</span>
        <span>&bull; Djarum Beasiswa Plus</span>
        <span>&bull; Pertamina Foundation</span>

    </div>

</section>


<!-- BEASISWA TERBARU -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">

        <div>

            <span class="text-crimson text-xs font-extrabold uppercase tracking-widest">
                Informasi Terbaru
            </span>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy mt-1">
                3 Beasiswa Pilihan Terkini
            </h2>

        </div>

        <a href="{{ route('beasiswa.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-bold text-navy hover:border-crimson hover:text-crimson transition-colors w-fit">

            <span>Jelajahi Semua Katalog</span>

            <svg class="w-4 h-4"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2.5"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 5l7 7-7 7"/>

            </svg>

        </a>

    </div>


    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @forelse(($beasiswa ?? []) as $item)

            <div class="tilt-card bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">

                <div>

                    <div class="flex items-center justify-between gap-2 mb-4">

                        <span class="px-3 py-1 rounded-full bg-crimson-soft text-crimson text-[11px] font-extrabold uppercase tracking-wider">
                            {{ $item->kategori }}
                        </span>

                        <span class="text-[11px] font-semibold text-slate-400">
                            Batas: {{ $item->deadline }}
                        </span>

                    </div>

                    <h3 class="font-heading font-extrabold text-lg text-navy leading-snug mb-2">
                        {{ $item->nama }}
                    </h3>

                    <p class="text-sm text-slate-600 leading-relaxed mb-5 line-clamp-3">
                        {{ $item->deskripsi }}
                    </p>

                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">

                    <span class="text-xs font-semibold text-slate-500 truncate">
                        {{ $item->sumber }}
                    </span>

                    <a href="{{ route('beasiswa.show', $item->id) }}"
                       class="shrink-0 inline-flex items-center gap-1 text-xs font-extrabold text-crimson hover:text-crimson-dark">

                        Detail &rarr;

                    </a>

                </div>

            </div>

        @empty

            <div class="md:col-span-3 text-center bg-white border border-slate-200 rounded-3xl p-10">

                <p class="text-slate-500 text-sm">
                    Informasi beasiswa belum tersedia.
                </p>

            </div>

        @endforelse

    </div>

</section>

@endsection
