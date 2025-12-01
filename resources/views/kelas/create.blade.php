@extends('layouts.app')

@section('title', 'Tambah Kelas')
@section('page-title', 'Tambah Kelas Baru')

@section('content')
<div class="card">
    <form action="{{ route('kelas.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Nama Kelas *</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: X RPL 1" class="w-full px-4 py-2 border rounded-lg" required>
                @error('nama')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tingkat *</label>
                <select name="tingkat" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Tingkat</option>
                    <option value="10" {{ old('tingkat') == '10' ? 'selected' : '' }}>Kelas 10</option>
                    <option value="11" {{ old('tingkat') == '11' ? 'selected' : '' }}>Kelas 11</option>
                    <option value="12" {{ old('tingkat') == '12' ? 'selected' : '' }}>Kelas 12</option>
                </select>
                @error('tingkat')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jurusan *</label>
                <select name="jurusan_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Jurusan</option>
                    @foreach($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}" {{ old('jurusan_id') == $jurusan->id ? 'selected' : '' }}>
                        {{ $jurusan->nama }}
                    </option>
                    @endforeach
                </select>
                @error('jurusan_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Wali Kelas</label>
                <select name="wali_kelas_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Pilih Wali Kelas</option>
                    @foreach($waliKelas as $guru)
                    <option value="{{ $guru->id }}" {{ old('wali_kelas_id') == $guru->id ? 'selected' : '' }}>
                        {{ $guru->name }}
                    </option>
                    @endforeach
                </select>
                @error('wali_kelas_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tahun Ajaran *</label>
                <select name="tahun_ajaran_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Tahun Ajaran</option>
                    @foreach($tahunAjarans as $ta)
                    <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id') == $ta->id ? 'selected' : '' }}>
                        {{ $ta->nama }} ({{ $ta->semester }})
                    </option>
                    @endforeach
                </select>
                @error('tahun_ajaran_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
