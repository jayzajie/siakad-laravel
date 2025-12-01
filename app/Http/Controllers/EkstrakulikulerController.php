<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Guru;
use Illuminate\Http\Request;

class EkstrakulikulerController extends Controller
{
    public function index()
    {
        $ekskuls = Ekstrakurikuler::with('pembina.user')
            ->withCount('siswaAktif')
            ->paginate(20);
        return view('ekstrakurikuler.index', compact('ekskuls'));
    }

    public function create()
    {
        $gurus = Guru::with('user')->get();
        return view('ekstrakurikuler.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'pembina_id' => 'required|exists:guru,id',
            'jadwal' => 'nullable|string|max:255',
            'kuota' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        Ekstrakurikuler::create($validated);

        return redirect()->route('ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil ditambahkan');
    }

    public function show(Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->load(['pembina.user', 'siswaAktif.user']);
        return view('ekstrakurikuler.show', compact('ekstrakurikuler'));
    }

    public function edit(Ekstrakurikuler $ekstrakurikuler)
    {
        $gurus = Guru::with('user')->get();
        return view('ekstrakurikuler.edit', compact('ekstrakurikuler', 'gurus'));
    }

    public function update(Request $request, Ekstrakurikuler $ekstrakurikuler)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'pembina_id' => 'required|exists:guru,id',
            'jadwal' => 'nullable|string|max:255',
            'kuota' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $ekstrakurikuler->update($validated);

        return redirect()->route('ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil diupdate');
    }

    public function destroy(Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->delete();

        return redirect()->route('ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil dihapus');
    }

    public function daftar(Request $request, Ekstrakurikuler $ekstrakurikuler)
    {
        $siswa = auth()->user()->siswa;

        if (!$siswa) {
            return back()->with('error', 'Hanya siswa yang bisa mendaftar ekstrakurikuler');
        }

        if ($ekstrakurikuler->isKuotaPenuh()) {
            return back()->with('error', 'Kuota ekstrakurikuler sudah penuh');
        }

        if ($ekstrakurikuler->siswa()->where('siswa_id', $siswa->id)->exists()) {
            return back()->with('error', 'Anda sudah terdaftar di ekstrakurikuler ini');
        }

        $ekstrakurikuler->siswa()->attach($siswa->id, [
            'tanggal_daftar' => now(),
            'status' => 'aktif',
        ]);

        return back()->with('success', 'Berhasil mendaftar ekstrakurikuler');
    }
}
