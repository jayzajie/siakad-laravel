<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Absensi;
use App\Models\Nilai;
use App\Models\Pendaftar;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isGuru()) {
            return $this->guruDashboard();
        } elseif ($user->isSiswa()) {
            return $this->siswaDashboard();
        } elseif ($user->isOrtu()) {
            return $this->ortuDashboard();
        }

        abort(403, 'Role tidak dikenali');
    }

    private function adminDashboard()
    {
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalKelas = Kelas::count();
        $totalPrestasi = \App\Models\Prestasi::count();

        // Sebaran siswa per jurusan dengan count
        $sebaranJurusan = Jurusan::withCount('siswa')->get();

        // Top ekstrakurikuler dengan peserta terbanyak
        $topEkskul = \App\Models\Ekstrakurikuler::withCount('peserta')
            ->orderBy('peserta_count', 'desc')
            ->take(6)
            ->get();

        // Aktivitas terkini (dummy data - bisa diganti dengan data real)
        $aktivitasTerkini = [
            [
                'title' => 'Siswa baru mendaftar PSB Online',
                'time' => '5 menit yang lalu',
                'color' => 'bg-blue-500'
            ],
            [
                'title' => 'Laporan nilai semester telah diperbarui',
                'time' => '15 menit yang lalu',
                'color' => 'bg-green-500'
            ],
            [
                'title' => 'Jadwal ujian tengah semester ditambahkan',
                'time' => '1 jam yang lalu',
                'color' => 'bg-yellow-500'
            ],
            [
                'title' => 'Backup data harian berhasil',
                'time' => '2 jam yang lalu',
                'color' => 'bg-purple-500'
            ],
        ];

        return view('dashboards.admin', compact(
            'totalSiswa',
            'totalGuru',
            'totalKelas',
            'totalPrestasi',
            'sebaranJurusan',
            'topEkskul',
            'aktivitasTerkini'
        ));
    }

    private function guruDashboard()
    {
        $guru = auth()->user()->guru;
        
        // Jadwal hari ini
        $today = now()->locale('id')->dayName;
        $jadwalHariIni = $guru->jadwal()
            ->where('hari', $today)
            ->with(['kelas', 'mataPelajaran'])
            ->orderBy('jam_mulai')
            ->get();

        // Kelas yang diajar
        $kelasDiajar = $guru->jadwal()
            ->with('kelas')
            ->distinct('kelas_id')
            ->get()
            ->pluck('kelas')
            ->unique('id');

        return view('dashboards.guru', compact('jadwalHariIni', 'kelasDiajar'));
    }

    private function siswaDashboard()
    {
        $siswa = auth()->user()->siswa;

        // Nilai terbaru
        $nilaiTerbaru = $siswa->nilai()
            ->with('mataPelajaran')
            ->latest()
            ->take(5)
            ->get();

        // Rekap absensi bulan ini
        $absensiStats = Absensi::where('siswa_id', $siswa->id)
            ->whereMonth('tanggal', now()->month)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        return view('dashboards.siswa', compact('nilaiTerbaru', 'absensiStats'));
    }

    private function ortuDashboard()
    {
        // TODO: implement parent-child relationship
        // For now, show placeholder
        return view('dashboards.ortu');
    }
}
