<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use App\Models\Role;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::with(['user', 'mataPelajaran'])->paginate(20);
        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        $mapels = MataPelajaran::all();
        return view('guru.create', compact('mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'phone' => 'nullable|string|max:20',
            'nip' => 'required|string|unique:guru,nip',
            'nuptk' => 'nullable|string|unique:guru,nuptk',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'is_active' => true,
            ]);

            $guruRole = Role::where('name', 'guru')->first();
            $user->roles()->attach($guruRole);

            Guru::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'nuptk' => $validated['nuptk'],
                'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
            ]);
        });

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan');
    }

    public function edit(Guru $guru)
    {
        $mapels = MataPelajaran::all();
        return view('guru.edit', compact('guru', 'mapels'));
    }

    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $guru->user_id,
            'phone' => 'nullable|string|max:20',
            'nip' => 'required|string|unique:guru,nip,' . $guru->id,
            'nuptk' => 'nullable|string|unique:guru,nuptk,' . $guru->id,
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $guru) {
            $guru->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
            ]);

            $guru->update([
                'nip' => $validated['nip'],
                'nuptk' => $validated['nuptk'],
                'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
            ]);
        });

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diupdate');
    }

    public function destroy(Guru $guru)
    {
        DB::transaction(function () use ($guru) {
            $user = $guru->user;
            $guru->delete();
            $user->delete();
        });

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus');
    }
}
