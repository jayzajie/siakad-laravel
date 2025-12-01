@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal Pelajaran')

@section('content')
<div class="card">
    <form action="{{ route('jadwal.update', $jadwal) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Mata Pelajaran *</label>
                <select name="mata_pelajaran_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Mata Pelajaran</option>
                    @foreach($mapels as $mapel)
                    <option value="{{ $mapel->id }}" {{ $jadwal->mata_pelajaran_id == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->nama }}
                    </option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Guru *</label>
                <select name="guru_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Guru</option>
                    @foreach($gurus as $guru)
                    <option value="{{ $guru->id }}" {{ $jadwal->guru_id == $guru->id ? 'selected' : '' }}>
                        {{ $guru->user->name }}
                    </option>
                    @endforeach
                </select>
                @error('guru_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Hari *</label>
                <select name="hari" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Hari</option>
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                    <option value="{{ $hari }}" {{ $jadwal->hari == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
                @error('hari')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Ruangan</label>
                <input type="text" name="ruangan" value="{{ old('ruangan', $jadwal->ruangan) }}" class="w-full px-4 py-2 border rounded-lg">
                @error('ruangan')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jam Mulai *</label>
                <input type="time" name="jam_mulai" value="{{ old('jam_mulai', $jadwal->jam_mulai) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('jam_mulai')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jam Selesai *</label>
                <input type="time" name="jam_selesai" value="{{ old('jam_selesai', $jadwal->jam_selesai) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('jam_selesai')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('jadwal.show', $jadwal->kelas_id) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
