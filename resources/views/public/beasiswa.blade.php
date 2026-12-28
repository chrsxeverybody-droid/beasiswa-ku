
@extends('layouts.app')

@section('title', 'Daftar Beasiswa | BEASISWA-KU')

@section('content')

<section class="bg-navy py-16 relative overflow-hidden">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <span class="text-rose-300 text-xs font-extrabold uppercase tracking-widest">
            Informasi Beasiswa
        </span>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-white mt-3">
            Temukan Beasiswa Impianmu
        </h1>

        <p class="text-slate-300 mt-4 max-w-2xl leading-relaxed">
            Jelajahi berbagai program beasiswa yang tersedia
            untuk mahasiswa Telkom University Surabaya.
        </p>

    </div>

</section>


<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <!-- PENCARIAN -->
    <div class="bg-white border border-slate-200 shadow-soft rounded-3xl p-5 sm:p-7 mb-10">

        <label for="searchBeasiswa"
               class="block text-sm font-bold text-navy mb-3">
            Cari Beasiswa
        </label>

        <div class="flex flex-col sm:flex-row gap-3">

            <div class="relative flex-1">

                <input
                    type="text"
                    id="searchBeasiswa"
                    placeholder="Cari nama atau penyelenggara beasiswa..."
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 pl-11 text-sm outline-none focus:border-crimson focus:ring-2 focus:ring-rose-100"
                >

                <svg class="w-5 h-5 text-slate-400 absolute left-4 top-3.5"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     viewBox="0 0 24 24">

                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>

                </svg>

            </div>

            <select
                id="filterKategori"
                class="sm:w-64 border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-crimson bg-white">

                <option value="">Semua Kategori</option>
                <option value="akademik">Akademik</option>
                <option value="ekonomi">Ekonomi</option>
                <option value="prestasi">Prestasi</option>
                <option value="non-akademik">Non-Akademik</option>

            </select>

        </div>

    </div>


    <!-- JUDUL KATALOG -->
    <div class="flex items-center justify-between gap-3 mb-7">

        <div>

            <h2 class="text-2xl font-extrabold text-navy">
                Katalog Beasiswa
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Pilih program beasiswa sesuai kebutuhanmu.
            </p>

        </div>

        <span class="text-xs sm:text-sm font-bold text-crimson"
              id="jumlahHasil">

            {{ count($beasiswa ?? []) }} Program

        </span>

    </div>


    <!-- DAFTAR BEASISWA -->
    <div id="daftarBeasiswa"
         class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse(($beasiswa ?? []) as $item)

            <article
                class="beasiswa-card bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-soft hover:border-rose-200 transition-all flex flex-col"
                data-nama="{{ strtolower($item->nama) }}"
                data-penyelenggara="{{ strtolower($item->sumber) }}"
                data-kategori="{{ strtolower($item->kategori) }}">

                <div class="flex items-center justify-between gap-2 mb-5">

                    <span class="px-3 py-1.5 rounded-full bg-crimson-soft text-crimson text-xs font-bold">
                        {{ $item->kategori }}
                    </span>

                    <span class="text-xs text-slate-400 font-medium">
                        {{ $item->deadline }}
                    </span>

                </div>

                <h3 class="text-lg font-extrabold text-navy mb-3">
                    {{ $item->nama }}
                </h3>

                <p class="text-sm text-slate-500 leading-relaxed mb-5 flex-1">
                    {{ $item->deskripsi }}
                </p>

                <div class="border-t border-slate-100 pt-4">

                    <p class="text-xs text-slate-500 mb-4">
                        Penyelenggara:
                        <span class="font-bold text-navy">
                            {{ $item->sumber }}
                        </span>
                    </p>

                    <a href="{{ route('beasiswa.show', $item->id) }}"
                       class="block text-center w-full rounded-xl bg-crimson text-white py-3 text-sm font-bold hover:bg-crimson-dark transition">

                        Lihat Detail Beasiswa &rarr;

                    </a>

                </div>

            </article>

        @empty

            <div class="col-span-full text-center bg-white rounded-3xl border border-slate-200 p-12">

                <div class="text-4xl mb-4">📚</div>

                <h3 class="text-lg font-extrabold text-navy">
                    Belum Ada Data Beasiswa
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    Data beasiswa akan ditampilkan setelah terhubung
                    dengan database.
                </p>

            </div>

        @endforelse

    </div>


    <div id="tidakDitemukan"
         class="hidden text-center py-12">

        <div class="text-4xl mb-3">🔎</div>

        <h3 class="font-extrabold text-navy">
            Beasiswa Tidak Ditemukan
        </h3>

        <p class="text-sm text-slate-500 mt-2">
            Coba gunakan kata kunci atau kategori lainnya.
        </p>

    </div>

</section>

@endsection


@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchBeasiswa');
    const filterKategori = document.getElementById('filterKategori');
    const cards = document.querySelectorAll('.beasiswa-card');
    const jumlahHasil = document.getElementById('jumlahHasil');
    const tidakDitemukan = document.getElementById('tidakDitemukan');

    function filterBeasiswa() {

        const keyword = searchInput.value.toLowerCase().trim();
        const kategori = filterKategori.value.toLowerCase();

        let jumlah = 0;

        cards.forEach(function (card) {

            const nama = card.dataset.nama || '';
            const penyelenggara = card.dataset.penyelenggara || '';
            const kategoriCard = card.dataset.kategori || '';

            const cocokKeyword =
                nama.includes(keyword) ||
                penyelenggara.includes(keyword);

            const cocokKategori =
                kategori === '' ||
                kategoriCard === kategori;

            if (cocokKeyword && cocokKategori) {

                card.style.display = 'flex';
                jumlah++;

            } else {

                card.style.display = 'none';

            }

        });

        jumlahHasil.textContent = jumlah + ' Program';

        tidakDitemukan.classList.toggle(
            'hidden',
            jumlah !== 0 || cards.length === 0
        );

    }

    searchInput.addEventListener('input', filterBeasiswa);
    filterKategori.addEventListener('change', filterBeasiswa);

});

</script>
@endpush
