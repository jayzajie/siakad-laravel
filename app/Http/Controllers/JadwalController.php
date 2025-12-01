<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Guru;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('jurusan')->get();
        return view('jadwal.index', compact('kelas'));
    }

    public function show(Kelas $kelas)
    {
        $jadwals = Jadwal::where('kelas_id', $kelas->id)
            ->with(['mataPelajaran', 'guru.user'])
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('jadwal.show', compact('kelas', 'jadwals'));
    }

    public function create(Request $request)
    {
        $kelas = Kelas::findOrFail($request->kelas_id);
        $mapels = MataPelajaran::all();
        $gurus = Guru::with('user')->get();

        return view('jadwal.create', compact('kelas', 'mapels', 'gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'ruangan' => 'nullable|string|max:50',
        ]);

        // Check for schedule conflicts
        $conflict = Jadwal::where('kelas_id', $validated['kelas_id'])
            ->where('hari', $validated['hari'])
            ->where(function($q) use ($validated) {
                $q->whereBetween('jam_mulai', [$validated['jam_mulai'], $validated['jam_selesai']])
                  ->orWhereBetween('jam_selesai', [$validated['jam_mulai'], $validated['jam_selesai']])
                  ->orWhere(function($q2) use ($validated) {
                      $q2->where('jam_mulai', '<=', $validated['jam_mulai'])
                         ->where('jam_selesai', '>=', $validated['jam_selesai']);
                  });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['jam_mulai' => 'Jadwal bentrok dengan jadwal lain'])->withInput();
        }

        Jadwal::create($validated);

        return redirect()->route('jadwal.show', $validated['kelas_id'])
            ->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function edit(Jadwal $jadwal)
    {
        $mapels = MataPelajaran::all();
        $gurus = Guru::with('user')->get();

        return view('jadwal.edit', compact('jadwal', 'mapels', 'gurus'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'ruangan' => 'nullable|string|max:50',
        ]);

        $jadwal->update($validated);

        return redirect()->route('jadwal.show', $jadwal->kelas_id)
            ->with('success', 'Jadwal berhasil diupdate');
    }

    public function destroy(Jadwal $jadwal)
    {
        $kelasId = $jadwal->kelas_id;
        $jadwal->delete();

        return redirect()->route('jadwal.show', $kelasId)
            ->with('success', 'Jadwal berhasil dihapus');
    }
}
