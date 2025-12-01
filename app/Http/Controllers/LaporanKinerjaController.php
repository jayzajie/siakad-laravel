<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanKinerjaController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::all();
        $selectedKelas = $request->get('kelas_id');

        $analisis = null;
        if ($selectedKelas) {
            $siswas = Siswa::where('kelas_id', $selectedKelas)
                ->with('user')
                ->get();

            $analisis = [];
            foreach ($siswas as $siswa) {
                // Rata-rata nilai
                $rataRataNilai = Nilai::where('siswa_id', $siswa->id)
                    ->avg('nilai_akhir');

                // Absensi
                $totalAbsensi = Absensi::where('siswa_id', $siswa->id)->count();
                $hadir = Absensi::where('siswa_id', $siswa->id)
                    ->where('status', 'hadir')
                    ->count();
                $persenKehadiran = $totalAbsensi > 0 ? ($hadir / $totalAbsensi) * 100 : 0;

                // Kategori kinerja
                $kategori = 'Kurang';
                if ($rataRataNilai >= 85 && $persenKehadiran >= 90) {
                    $kategori = 'Sangat Baik';
                } elseif ($rataRataNilai >= 75 && $persenKehadiran >= 80) {
                    $kategori = 'Baik';
                } elseif ($rataRataNilai >= 65 && $persenKehadiran >= 70) {
                    $kategori = 'Cukup';
                }

                $analisis[] = [
                    'siswa' => $siswa,
                    'rata_nilai' => round($rataRataNilai, 2),
                    'kehadiran' => round($persenKehadiran, 2),
                    'kategori' => $kategori
                ];
            }

            // Sort by rata nilai descending
            usort($analisis, function($a, $b) {
                return $b['rata_nilai'] <=> $a['rata_nilai'];
            });
        }

        return view('laporan.kinerja', compact('kelas', 'selectedKelas', 'analisis'));
    }
}
