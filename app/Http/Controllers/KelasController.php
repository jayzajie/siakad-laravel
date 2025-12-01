<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['jurusan', 'waliKelas', 'tahunAjaran'])
            ->withCount('siswa')
            ->paginate(20);
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        $tahunAjarans = TahunAjaran::all();
        $waliKelas = User::whereHas('roles', fn($q) => $q->where('name', 'guru'))->get();
        
        return view('kelas.create', compact('jurusans', 'tahunAjarans', 'waliKelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|in:10,11,12',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan');
    }

    public function edit(Kelas $kela)
    {
        $jurusans = Jurusan::all();
        $tahunAjarans = TahunAjaran::all();
        $waliKelas = User::whereHas('roles', fn($q) => $q->where('name', 'guru'))->get();
        
        return view('kelas.edit', compact('kela', 'jurusans', 'tahunAjarans', 'waliKelas'));
    }

    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|in:10,11,12',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);

        $kela->update($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil diupdate');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil dihapus');
    }
}
