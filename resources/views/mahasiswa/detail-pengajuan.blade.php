
@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Detail Pengajuan Beasiswa</h2>

    <h3>
        {{ $pendaftaran->beasiswa->nama_beasiswa }}
    </h3>

    <p>
        <strong>IPK:</strong>
        {{ $pendaftaran->ipk }}
    </p>

    <p>
        <strong>Semester:</strong>
        {{ $pendaftaran->semester }}
    </p>

    <p>
        <strong>Motivasi:</strong>
        {{ $pendaftaran->motivasi }}
    </p>

    <p>
        <strong>Status Pengajuan:</strong>
        {{ $pendaftaran->status }}
    </p>

    <h3>Catatan Admin</h3>

    <p>
        {{ $pendaftaran->catatan_admin
            ?? 'Belum ada catatan dari admin.' }}
    </p>

    <h3>Dokumen yang Telah Diunggah</h3>

    @foreach ($pendaftaran->dokumens as $dokumen)

        <p>
            {{ $dokumen->nama_file }}
            ({{ number_format(
                $dokumen->ukuran_file / 1024, 2
            ) }} KB)
        </p>

    @endforeach

    @if ($pendaftaran->status == 'Perlu perbaikan dokumen')

        <h3>Upload Dokumen Revisi</h3>

        <form action="{{ route(
            'mahasiswa.pendaftaran.revisi',
            $pendaftaran->id
        ) }}"
        method="POST"
        enctype="multipart/form-data">

            @csrf

            <input type="file"
                   name="dokumen"
                   accept=".pdf,application/pdf"
                   required>

            <small>PDF maksimal 2 MB.</small>

            <button type="submit">
                Kirim Dokumen Revisi
            </button>

        </form>

    @endif

    <a href="{{ route('mahasiswa.riwayat') }}">
        Kembali ke Riwayat
    </a>

</div>

@endsection
