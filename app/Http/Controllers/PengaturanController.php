<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $tahunAjarans = TahunAjaran::latest()->get();
        return view('pengaturan.index', compact('tahunAjarans'));
    }

    public function storeTahunAjaran(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'semester' => 'required|in:Ganjil,Genap',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        // Set all other tahun ajaran to inactive
        if ($request->has('is_active')) {
            TahunAjaran::query()->update(['is_active' => false]);
            $validated['is_active'] = true;
        }

        TahunAjaran::create($validated);

        return back()->with('success', 'Tahun ajaran berhasil ditambahkan');
    }

    public function setActiveTahunAjaran(TahunAjaran $tahunAjaran)
    {
        TahunAjaran::query()->update(['is_active' => false]);
        $tahunAjaran->update(['is_active' => true]);

        return back()->with('success', 'Tahun ajaran aktif berhasil diubah');
    }
}
