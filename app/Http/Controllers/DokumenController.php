<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index()
    {
        $query = Dokumen::with(['uploader', 'kelas']);

        if (!auth()->user()->isAdmin()) {
            $query->where('is_public', true);
        }

        $dokumens = $query->latest()->paginate(20);

        return view('dokumen.index', compact('dokumens'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('dokumen.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:surat,sk,laporan,lainnya',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:5120',
            'kelas_id' => 'nullable|exists:kelas,id',
            'is_public' => 'boolean',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['file_path'] = $request->file('file')->store('dokumen', 'public');
        $validated['uploaded_by'] = auth()->id();

        Dokumen::create($validated);

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diupload');
    }

    public function download(Dokumen $dokumen)
    {
        return Storage::disk('public')->download($dokumen->file_path, $dokumen->judul);
    }

    public function edit(Dokumen $dokumen)
    {
        $kelas = Kelas::all();
        return view('dokumen.edit', compact('dokumen', 'kelas'));
    }

    public function update(Request $request, Dokumen $dokumen)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:surat,sk,laporan,lainnya',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:5120',
            'kelas_id' => 'nullable|exists:kelas,id',
            'is_public' => 'boolean',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('file')) {
            // Delete old file
            Storage::disk('public')->delete($dokumen->file_path);
            // Store new file
            $validated['file_path'] = $request->file('file')->store('dokumen', 'public');
        }

        $dokumen->update($validated);

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil diupdate');
    }

    public function destroy(Dokumen $dokumen)
    {
        Storage::disk('public')->delete($dokumen->file_path);
        $dokumen->delete();

        return redirect()->route('dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus');
    }
}
