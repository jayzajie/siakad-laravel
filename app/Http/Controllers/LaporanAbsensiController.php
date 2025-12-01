<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanAbsensiController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::all();
        $selectedKelas = $request->get('kelas_id');
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        $rekap = null;
        if ($selectedKelas) {
            $rekap = Absensi::where('kelas_id', $selectedKelas)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->with('siswa.user')
                ->select('siswa_id', 
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir'),
                    DB::raw('SUM(CASE WHEN status = "sakit" THEN 1 ELSE 0 END) as sakit'),
                    DB::raw('SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin'),
                    DB::raw('SUM(CASE WHEN status = "alpha" THEN 1 ELSE 0 END) as alpha')
                )
                ->groupBy('siswa_id')
                ->get();
        }

        return view('laporan.absensi', compact('kelas', 'selectedKelas', 'bulan', 'tahun', 'rekap'));
    }
}
