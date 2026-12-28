
@extends('layouts.app')

@section('content')

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <!-- JUDUL -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">

        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-crimson-soft text-crimson text-xs font-extrabold uppercase tracking-wider mb-2">
                Pemantauan Status
            </span>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy">
                Riwayat & Status Pengajuan
            </h2>

            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                *Status <strong>Terverifikasi</strong> bukan berarti otomatis
                diterima sebagai penerima beasiswa.
            </p>
        </div>

        <a
            href="{{ route('mahasiswa.pendaftaran') }}"
            class="btn-shimmer px-5 py-2.5 rounded-xl bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white text-sm font-bold shadow-crimson w-fit"
        >
            + Pengajuan Baru
        </a>

    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABEL RIWAYAT -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-soft overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse">

                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">

                    <tr>
                        <th class="py-4 px-5 font-bold">
                            Program Beasiswa
                        </th>

                        <th class="py-4 px-5 font-bold">
                            Tanggal
                        </th>

                        <th class="py-4 px-5 font-bold">
                            Dokumen PDF
                        </th>

                        <th class="py-4 px-5 font-bold">
                            Status & Catatan Admin
                        </th>

                        <th class="py-4 px-5 font-bold text-right">
                            Aksi
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100 text-sm">

                    @forelse($pendaftarans as $pendaftaran)

                        <tr class="hover:bg-slate-50/70">

                            <!-- NAMA BEASISWA -->
                            <td class="py-4 px-5 font-bold text-navy">
                                {{ $pendaftaran->beasiswa->nama_beasiswa ?? '-' }}
                            </td>

                            <!-- TANGGAL -->
                            <td class="py-4 px-5 text-xs text-slate-500">
                                {{ $pendaftaran->created_at->format('d M Y') }}
                            </td>

                            <!-- DOKUMEN -->
                            <td class="py-4 px-5 text-xs font-semibold text-crimson">

                                @forelse($pendaftaran->dokumens as $dokumen)

                                    <div class="mb-1">
                                        {{ $dokumen->nama_file }}
                                    </div>

                                @empty

                                    <span class="text-slate-400">
                                        Belum ada dokumen
                                    </span>

                                @endforelse

                            </td>

                            <!-- STATUS DAN CATATAN -->
                            <td class="py-4 px-5">

                                @php
                                    $statusClass = match($pendaftaran->status) {
                                        'Menunggu verifikasi' => 'bg-amber-100 text-amber-800',
                                        'Sedang diverifikasi' => 'bg-blue-100 text-blue-800',
                                        'Perlu perbaikan dokumen' => 'bg-orange-100 text-orange-800',
                                        'Terverifikasi' => 'bg-green-100 text-green-800',
                                        'Ditolak' => 'bg-red-100 text-red-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp

                                <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold {{ $statusClass }}">
                                    {{ $pendaftaran->status }}
                                </span>

                                @if($pendaftaran->catatan_admin)

                                    <p class="text-[11px] text-slate-500 mt-1 italic">
                                        "{{ $pendaftaran->catatan_admin }}"
                                    </p>

                                @endif

                            </td>

                            <!-- AKSI -->
                            <td class="py-4 px-5 text-right">

                                <a
                                    href="{{ route('mahasiswa.pendaftaran.detail', $pendaftaran->id) }}"
                                    class="px-3 py-1.5 rounded-lg bg-slate-100 text-navy text-xs font-extrabold hover:bg-slate-200"
                                >
                                    Lihat Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400 text-sm">
                                Belum ada riwayat pengajuan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</section>

@endsection
