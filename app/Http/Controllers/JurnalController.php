<?php

namespace App\Http\Controllers;

use App\Models\JurnalPembelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class JurnalController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            // Admin can see all journals
            $jurnals = JurnalPembelajaran::with(['guru.user', 'kelas', 'mataPelajaran'])
                ->latest('tanggal')
                ->paginate(20);
        } else {
            // Guru only sees their own journals
            $jurnals = JurnalPembelajaran::where('guru_id', $user->guru->id)
                ->with(['kelas', 'mataPelajaran'])
                ->latest('tanggal')
                ->paginate(20);
        }

        return view('jurnal.index', compact('jurnals'));
    }

    public function create()
    {
        $guru = auth()->user()->guru;
        $kelas = Kelas::all();
        $mapels = MataPelajaran::all();

        return view('jurnal.create', compact('kelas', 'mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'tanggal' => 'required|date',
            'jam_ke' => 'required|integer|min:1|max:12',
            'materi' => 'required|string',
            'metode' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $validated['guru_id'] = auth()->user()->guru->id;

        JurnalPembelajaran::create($validated);

        return redirect()->route('jurnal.index')
            ->with('success', 'Jurnal pembelajaran berhasil ditambahkan');
    }

    public function show(JurnalPembelajaran $jurnal)
    {
        $jurnal->load(['kelas', 'mataPelajaran', 'guru.user']);
        return view('jurnal.show', compact('jurnal'));
    }
}
