<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use Illuminate\Http\Request;

class BeasiswaController extends Controller
{
    // Data untuk katalog publik (/beasiswa)
    public function katalog()
    {
        $beasiswa = Beasiswa::orderBy('id')->get();
        return view('public.beasiswa', compact('beasiswa'));
    }

    public function index(Request $request)
    {
        $query = Beasiswa::query();

        if ($request->filled('search')) {
            $keyword = '%' . $request->search . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_beasiswa', 'like', $keyword)
                    ->orWhere('deskripsi', 'like', $keyword)
                    ->orWhere('sumber', 'like', $keyword);
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        $beasiswas = $query->orderBy('id')->get();
        return view('beasiswa.index', compact('beasiswas'));
    }

    public function create()
    {
        return view('beasiswa.create');
    }

    public function store(Request $request)
    {
        Beasiswa::create($this->validasi($request));
        return redirect()->route('kelola.beasiswa.index');
    }

    public function edit(Beasiswa $beasiswa)
    {
        return view('beasiswa.edit', compact('beasiswa'));
    }

    public function update(Request $request, Beasiswa $beasiswa)
    {
        $beasiswa->update($this->validasi($request));
        return redirect()->route('kelola.beasiswa.index');
    }

    public function destroy(Beasiswa $beasiswa)
    {
        $beasiswa->delete();
        return redirect()->route('kelola.beasiswa.index');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_beasiswa'      => 'required|string|max:255',
            'kategori'           => 'required|in:Prestasi,Bantuan Biaya,Riset,Eksternal',
            'batas_waktu'        => 'required|date',
            'sumber'             => 'required|string|max:255',
            'deskripsi'          => 'required|string',
            'persyaratan'        => 'required|string',
            'dokumen_dibutuhkan' => 'required|string',
        ]);
    }
}
