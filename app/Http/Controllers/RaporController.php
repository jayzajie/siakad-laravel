<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    public function index()
    {
        if (auth()->user()->isSiswa()) {
            $siswa = auth()->user()->siswa;
            return redirect()->route('rapor.show', $siswa);
        }

        $kelas = Kelas::all();
        return view('rapor.index', compact('kelas'));
    }

    public function show(Siswa $siswa)
    {
        $siswa->load(['user', 'kelas.jurusan', 'kelas.tahunAjaran']);
        
        $nilais = Nilai::where('siswa_id', $siswa->id)
            ->with(['mataPelajaran', 'materi'])
            ->get()
            ->groupBy('mata_pelajaran_id');

        $rekapNilai = [];
        foreach ($nilais as $mapelId => $nilaiMapel) {
            $mapel = $nilaiMapel->first()->mataPelajaran;
            $nilaiAkhir = $nilaiMapel->avg('nilai_akhir');
            $kkm = $mapel->kkm;
            
            $rekapNilai[] = [
                'mapel' => $mapel->nama,
                'kkm' => $kkm,
                'nilai' => round($nilaiAkhir, 2),
                'predikat' => $this->getPredikat($nilaiAkhir),
                'keterangan' => $nilaiAkhir >= $kkm ? 'Tuntas' : 'Belum Tuntas'
            ];
        }

        return view('rapor.show', compact('siswa', 'rekapNilai'));
    }

    public function downloadPdf(Siswa $siswa)
    {
        // TODO: Implement PDF generation using DomPDF or similar
        return back()->with('info', 'Fitur download PDF akan segera tersedia');
    }

    private function getPredikat($nilai)
    {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        if ($nilai >= 60) return 'D';
        return 'E';
    }
}
