<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    public function index()
    {
        $query = Prestasi::with('siswa.user');

        // Filter by siswa if logged in as siswa
        if (auth()->user()->isSiswa()) {
            $query->where('siswa_id', auth()->user()->siswa->id);
        }

        $prestasis = $query->latest()->paginate(20);
        return view('prestasi.index', compact('prestasis'));
    }

    public function create()
    {
        $siswas = Siswa::with('user')->get();
        return view('prestasi.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis' => 'required|in:akademik,non-akademik',
            'nama_prestasi' => 'required|string|max:255',
            'tingkat' => 'required|in:sekolah,kecamatan,kota,provinsi,nasional,internasional',
            'peringkat' => 'required|string|max:50',
            'tanggal' => 'required|date',
            'penyelenggara' => 'required|string|max:255',
            'bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('bukti')) {
            $validated['bukti_path'] = $request->file('bukti')->store('prestasi', 'public');
        }

        Prestasi::create($validated);

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil ditambahkan');
    }

    public function edit(Prestasi $prestasi)
    {
        $siswas = Siswa::with('user')->get();
        return view('prestasi.edit', compact('prestasi', 'siswas'));
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jenis' => 'required|in:akademik,non-akademik',
            'nama_prestasi' => 'required|string|max:255',
            'tingkat' => 'required|in:sekolah,kecamatan,kota,provinsi,nasional,internasional',
            'peringkat' => 'required|string|max:50',
            'tanggal' => 'required|date',
            'penyelenggara' => 'required|string|max:255',
            'bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('bukti')) {
            // Delete old file
            if ($prestasi->bukti_path) {
                Storage::disk('public')->delete($prestasi->bukti_path);
            }
            $validated['bukti_path'] = $request->file('bukti')->store('prestasi', 'public');
        }

        $prestasi->update($validated);

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil diupdate');
    }

    public function destroy(Prestasi $prestasi)
    {
        if ($prestasi->bukti_path) {
            Storage::disk('public')->delete($prestasi->bukti_path);
        }

        $prestasi->delete();

        return redirect()->route('prestasi.index')
            ->with('success', 'Prestasi berhasil dihapus');
    }
}
