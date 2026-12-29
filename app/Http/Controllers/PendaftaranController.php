<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\Pendaftaran;
use App\Models\Dokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
     // Menampilkan formulir pendaftaran
    public function create()
    {
        $beasiswas = Beasiswa::all();

        return view('mahasiswa.pendaftaran', compact('beasiswas'));
    }

    // Menyimpan pengajuan beasiswa
    public function store(Request $request)
    {
        $request->validate([
            'beasiswa_id' => 'required|exists:beasiswas,id',
            'ipk' => 'required|numeric|min:0|max:4',
            'semester' => 'required|integer|min:1|max:14',
            'motivasi' => 'required|string',
            'dokumen' => 'required|file|mimes:pdf|max:2048',
        ], [
            'beasiswa_id.required' => 'Program beasiswa wajib dipilih.',
            'ipk.required' => 'IPK wajib diisi.',
            'ipk.max' => 'IPK maksimal adalah 4.00.',
            'semester.required' => 'Semester wajib diisi.',
            'motivasi.required' => 'Motivasi wajib diisi.',
            'dokumen.required' => 'Dokumen wajib diunggah.',
            'dokumen.mimes' => 'Dokumen harus berformat PDF.',
            'dokumen.max' => 'Ukuran dokumen maksimal 2 MB.',
        ]);

        $path = $request->file('dokumen')
            ->store('dokumen-pendaftaran', 'local');

        try {
            DB::transaction(function () use ($request, $path) {

                $pendaftaran = Pendaftaran::create([
                    'user_id' => Auth::id(),
                    'beasiswa_id' => $request->beasiswa_id,
                    'ipk' => $request->ipk,
                    'semester' => $request->semester,
                    'motivasi' => $request->motivasi,
                    'status' => 'Menunggu verifikasi',
                ]);

                $file = $request->file('dokumen');

                $pendaftaran->dokumens()->create([
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_file' => $file->getClientMimeType(),
                    'ukuran_file' => $file->getSize(),
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        return redirect()
            ->route('mahasiswa.riwayat')
            ->with('success', 'Pengajuan beasiswa berhasil dikirim!');
    }

    // Menampilkan riwayat pengajuan
    public function riwayat()
    {
        $pendaftarans = Pendaftaran::with([
            'beasiswa',
            'dokumens'
        ])
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        return view('mahasiswa.riwayat',
            compact('pendaftarans'));
    }

    // Menampilkan detail pengajuan
    public function show($id)
    {
        $pendaftaran = Pendaftaran::with([
            'beasiswa',
            'dokumens'
        ])
        ->where('user_id', Auth::id())
        ->findOrFail($id);

        return view('mahasiswa.detail-pengajuan',
            compact('pendaftaran'));
    }

    // Mengunggah dokumen revisi
    public function revisi(Request $request, $id)
    {
        $request->validate([
            'dokumen' => 'required|file|mimes:pdf|max:2048',
        ], [
            'dokumen.mimes' => 'Dokumen harus berformat PDF.',
            'dokumen.max' => 'Ukuran dokumen maksimal 2 MB.',
        ]);

        $pendaftaran = Pendaftaran::where('user_id', Auth::id())
            ->where('status', 'Perlu perbaikan dokumen')
            ->findOrFail($id);

        $file = $request->file('dokumen');

        $path = $file->store('dokumen-pendaftaran', 'local');

        try {
            DB::transaction(function () use (
                $pendaftaran, $file, $path
            ) {
                $pendaftaran->dokumens()->create([
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'tipe_file' => $file->getClientMimeType(),
                    'ukuran_file' => $file->getSize(),
                ]);

                $pendaftaran->update([
                    'status' => 'Menunggu verifikasi',
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        return redirect()
            ->route('mahasiswa.riwayat')
            ->with('success', 'Dokumen revisi berhasil dikirim.');
    }

    public function download($id, $dokumenId)
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())
            ->findOrFail($id);

        $dokumen = Dokumen::where('pendaftaran_id', $pendaftaran->id)
            ->findOrFail($dokumenId);

        return Storage::disk('local')->download(
            $dokumen->path_file,
            $dokumen->nama_file
        );
    }
}
