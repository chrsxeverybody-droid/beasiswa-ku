<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\Dokumen;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftarans = Pendaftaran::with(['beasiswa', 'dokumens'])
            ->where('user_id', auth()->id())->latest()->get();

        return view('mahasiswa.riwayat', compact('pendaftarans'));
    }

    public function create()
    {
        $beasiswas = Beasiswa::whereDate('batas_waktu', '>=', today())->orderBy('nama_beasiswa')->get();

        return view('mahasiswa.pendaftaran', compact('beasiswas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'beasiswa_id' => 'required|exists:beasiswas,id',
            'ipk' => 'required|numeric|min:0|max:4',
            'semester' => 'required|integer|min:1|max:14',
            'motivasi' => 'required|string|max:5000',
            'dokumen' => 'required|file|mimes:pdf|max:2048',
        ]);

        $tutup = Beasiswa::findOrFail($data['beasiswa_id'])->batas_waktu;
        if (\Carbon\Carbon::parse($tutup)->endOfDay()->isPast()) {
            return back()->withInput()->withErrors(['beasiswa_id' => 'Pendaftaran beasiswa ini sudah ditutup.']);
        }

        $sudahAda = Pendaftaran::where('user_id', auth()->id())
            ->where('beasiswa_id', $data['beasiswa_id'])
            ->where('status', '!=', 'Ditolak')->exists();
        if ($sudahAda) {
            return back()->withInput()->withErrors(['beasiswa_id' => 'Anda sudah mengajukan beasiswa ini.']);
        }

        DB::transaction(function () use ($data, $request) {
            $pendaftaran = Pendaftaran::create([
                ...collect($data)->except('dokumen')->all(),
                'user_id' => auth()->id(),
                'status' => 'Menunggu verifikasi',
            ]);
            $this->simpanDokumen($pendaftaran, $request);
        });

        return redirect()->route('pendaftaran.index')->with('success', 'Pengajuan beasiswa berhasil dikirim!');
    }

    public function revisi(Request $request, Pendaftaran $pendaftaran)
    {
        abort_unless($pendaftaran->user_id === auth()->id(), 403);
        abort_unless($pendaftaran->status === 'Perlu perbaikan dokumen', 403);
        $request->validate(['dokumen' => 'required|file|mimes:pdf|max:2048']);

        DB::transaction(function () use ($pendaftaran, $request) {
            $this->simpanDokumen($pendaftaran, $request);
            $pendaftaran->update(['status' => 'Menunggu verifikasi']);
        });

        return redirect()->route('pendaftaran.index')->with('success', 'Dokumen revisi berhasil dikirim!');
    }

    public function unduh(Dokumen $dokumen)
    {
        abort_unless($dokumen->pendaftaran->user_id === auth()->id(), 403);

        return Storage::disk('local')->download($dokumen->path, $dokumen->nama_asli);
    }

    private function simpanDokumen(Pendaftaran $pendaftaran, Request $request): void
    {
        $file = $request->file('dokumen');
        $pendaftaran->dokumens()->create([
            'nama_asli' => $file->getClientOriginalName(),
            'path' => $file->store('dokumen', 'local'),
            'ukuran' => $file->getSize(),
        ]);
    }
}
