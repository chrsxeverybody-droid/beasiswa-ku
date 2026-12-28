<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use Illuminate\Http\Request;

class BeasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Beasiswa::query();

        if ($request->filled('search')) {
            $query->where(
                'nama_beasiswa',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('kategori')) {
            $query->where(
                'kategori',
                $request->kategori
            );
        }

        $beasiswas = $query->latest()->paginate(10);
        return view('beasiswa.index', compact('beasiswas'));
    }

    public function create()
    {
        return view('beasiswa.create');
    }

    public function store(Request $request)
    {
        Beasiswa::create($this->validasi($request));
        return redirect()->route('beasiswa.index');
    }

    public function edit(Beasiswa $beasiswa)
    {
        return view('beasiswa.edit', compact('beasiswa'));
    }

    public function update(Request $request, Beasiswa $beasiswa)
    {
        $beasiswa->update($this->validasi($request));
        return redirect()->route('beasiswa.index');
    }

    public function destroy(Beasiswa $beasiswa)
    {
        $beasiswa->delete();
        return redirect()->route('beasiswa.index');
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
