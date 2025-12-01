@extends('layouts.app')

@section('title', 'Tambah Jadwal')
@section('page-title', 'Tambah Jadwal Pelajaran')

@section('content')
<div class="card">
    <form action="{{ route('jadwal.store') }}" method="POST">
        @csrf
        <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
        
        <div class="mb-4">
            <strong>Kelas:</strong> {{ $kelas->nama }} - {{ $kelas->jurusan->nama }}
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Mata Pelajaran *</label>
                <select name="mata_pelajaran_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Mata Pelajaran</option>
                    @foreach($mapels as $mapel)
                    <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Guru *</label>
                <select name="guru_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Guru</option>
                    @foreach($gurus as $guru)
                    <option value="{{ $guru->id }}">{{ $guru->user->name }}</option>
                    @endforeach
                </select>
                @error('guru_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Hari *</label>
                <select name="hari" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Hari</option>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                </select>
                @error('hari')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Ruangan</label>
                <input type="text" name="ruangan" value="{{ old('ruangan') }}" placeholder="Contoh: Lab RPL" class="w-full px-4 py-2 border rounded-lg">
                @error('ruangan')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jam Mulai *</label>
                <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('jam_mulai')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jam Selesai *</label>
                <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('jam_selesai')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('jadwal.show', $kelas) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
