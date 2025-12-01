<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('jurusan')->get();
        $mapels = MataPelajaran::all();
        
        return view('nilai.index', compact('kelas', 'mapels'));
    }

    public function input(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
        ]);

        $kelas = Kelas::with(['siswa.user'])->findOrFail($validated['kelas_id']);
        $mapel = MataPelajaran::findOrFail($validated['mata_pelajaran_id']);
        $tahunAjaran = TahunAjaran::getActive();

        // Get existing nilai
        $existingNilai = Nilai::where('mata_pelajaran_id', $mapel->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->whereIn('siswa_id', $kelas->siswa->pluck('id'))
            ->get()
            ->keyBy('siswa_id');

        return view('nilai.input', compact('kelas', 'mapel', 'tahunAjaran', 'existingNilai'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'nilai' => 'required|array',
            'nilai.*.siswa_id' => 'required|exists:siswa,id',
            'nilai.*.nilai_tugas' => 'nullable|numeric|min:0|max:100',
            'nilai.*.nilai_uts' => 'nullable|numeric|min:0|max:100',
            'nilai.*.nilai_uas' => 'nullable|numeric|min:0|max:100',
        ]);

        foreach ($validated['nilai'] as $data) {
            $nilai = Nilai::updateOrCreate(
                [
                    'siswa_id' => $data['siswa_id'],
                    'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                    'tahun_ajaran_id' => $validated['tahun_ajaran_id'],
                ],
                [
                    'nilai_tugas' => $data['nilai_tugas'] ?? null,
                    'nilai_uts' => $data['nilai_uts'] ?? null,
                    'nilai_uas' => $data['nilai_uas'] ?? null,
                ]
            );

            // Calculate final grade if all components exist
            if ($nilai->nilai_tugas && $nilai->nilai_uts && $nilai->nilai_uas) {
                $nilai->calculateNilaiAkhir();
            }
        }

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil disimpan');
    }

    public function rapor(Siswa $siswa)
    {
        $tahunAjaran = TahunAjaran::getActive();
        
        $nilaiList = Nilai::with('mataPelajaran')
            ->where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->get();

        return view('nilai.rapor', compact('siswa', 'tahunAjaran', 'nilaiList'));
    }
}
