<?php

namespace App\Http\Controllers;

use App\Models\InfoSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InfoSekolahController extends Controller
{
    public function index()
    {
        $info = InfoSekolah::getInstance();
        return view('info-sekolah.index', compact('info'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'npsn' => 'required|string|max:20',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email',
            'website' => 'nullable|url',
            'kepala_sekolah' => 'required|string|max:255',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:1024',
        ]);

        $info = InfoSekolah::getInstance();

        if ($request->hasFile('logo')) {
            if ($info->logo_path) {
                Storage::disk('public')->delete($info->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('logo', 'public');
        }

        $info->update($validated);

        return redirect()->route('info-sekolah.index')
            ->with('success', 'Info sekolah berhasil diupdate');
    }
}
