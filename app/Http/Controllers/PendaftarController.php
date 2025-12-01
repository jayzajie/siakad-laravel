<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Jurusan;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PendaftarController extends Controller
{
    // Public registration form
    public function form()
    {
        $jurusans = Jurusan::all();
        return view('pendaftar.form', compact('jurusans'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pendaftar,email',
            'phone' => 'required|string|max:20',
            'jurusan_pilihan' => 'required|exists:jurusan,id',
            'asal_sekolah' => 'nullable|string|max:255',
        ]);

        Pendaftar::create($validated);

        return redirect()->route('pendaftar.form')
            ->with('success', 'Pendaftaran berhasil! Silakan tunggu konfirmasi dari admin.');
    }

    // Admin management
    public function index()
    {
        $pendaftar = Pendaftar::with('jurusan')->latest()->paginate(20);
        return view('pendaftar.index', compact('pendaftar'));
    }

    public function approve(Pendaftar $pendaftar)
    {
        DB::transaction(function () use ($pendaftar) {
            // Create user account
            $user = User::create([
                'name' => $pendaftar->nama,
                'email' => $pendaftar->email,
                'password' => Hash::make('password123'), // Default password
                'phone' => $pendaftar->phone,
                'is_active' => true,
            ]);

            // Assign siswa role
            $siswaRole = Role::where('name', 'siswa')->first();
            $user->roles()->attach($siswaRole);

            // Create siswa record (without kelas for now)
            Siswa::create([
                'user_id' => $user->id,
                'nis' => 'PSB' . date('Y') . str_pad($pendaftar->id, 4, '0', STR_PAD_LEFT),
                'nisn' => null,
                'kelas_id' => null,
                'nama_ortu' => null,
                'kontak_ortu' => null,
            ]);

            // Update pendaftar status
            $pendaftar->update(['status' => 'approved']);
        });

        return redirect()->route('pendaftar.index')
            ->with('success', 'Pendaftar berhasil disetujui dan akun siswa telah dibuat');
    }

    public function reject(Request $request, Pendaftar $pendaftar)
    {
        $validated = $request->validate([
            'catatan' => 'required|string',
        ]);

        $pendaftar->update([
            'status' => 'rejected',
            'catatan' => $validated['catatan'],
        ]);

        return redirect()->route('pendaftar.index')
            ->with('success', 'Pendaftar berhasil ditolak');
    }
}
