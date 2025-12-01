<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('jurusan')->get();
        return view('absensi.index', compact('kelas'));
    }

    public function input(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date',
        ]);

        $kelas = Kelas::with(['siswa.user'])->findOrFail($validated['kelas_id']);
        $tanggal = $validated['tanggal'];

        // Get existing absensi for this date
        $existingAbsensi = Absensi::where('kelas_id', $kelas->id)
            ->where('tanggal', $tanggal)
            ->pluck('status', 'siswa_id');

        return view('absensi.input', compact('kelas', 'tanggal', 'existingAbsensi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date',
            'absensi' => 'required|array',
            'absensi.*.siswa_id' => 'required|exists:siswa,id',
            'absensi.*.status' => 'required|in:H,I,S,A',
            'absensi.*.keterangan' => 'nullable|string',
        ]);

        foreach ($validated['absensi'] as $data) {
            Absensi::updateOrCreate(
                [
                    'siswa_id' => $data['siswa_id'],
                    'tanggal' => $validated['tanggal'],
                ],
                [
                    'kelas_id' => $validated['kelas_id'],
                    'status' => $data['status'],
                    'keterangan' => $data['keterangan'] ?? null,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil disimpan');
    }

    public function rekap(Request $request)
    {
        $kelas = Kelas::with('jurusan')->get();
        
        $rekapData = null;
        if ($request->has('kelas_id') && $request->has('bulan')) {
            $rekapData = Absensi::with('siswa.user')
                ->where('kelas_id', $request->kelas_id)
                ->whereYear('tanggal', substr($request->bulan, 0, 4))
                ->whereMonth('tanggal', substr($request->bulan, 5, 2))
                ->get()
                ->groupBy('siswa_id');
        }

        return view('absensi.rekap', compact('kelas', 'rekapData'));
    }
}
