@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')
@section('page-title', 'Tambah Mata Pelajaran')

@section('content')
<div class="card">
    <form action="{{ route('mata-pelajaran.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Kode *</label>
                <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Contoh: MAT" class="w-full px-4 py-2 border rounded-lg" required>
                @error('kode')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Nama Mata Pelajaran *</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Matematika" class="w-full px-4 py-2 border rounded-lg" required>
                @error('nama')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">KKM *</label>
                <input type="number" name="kkm" value="{{ old('kkm', 75) }}" min="0" max="100" class="w-full px-4 py-2 border rounded-lg" required>
                @error('kkm')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kategori *</label>
                <select name="kategori" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Kategori</option>
                    <option value="wajib" {{ old('kategori') == 'wajib' ? 'selected' : '' }}>Wajib</option>
                    <option value="pilihan" {{ old('kategori') == 'pilihan' ? 'selected' : '' }}>Pilihan</option>
                </select>
                @error('kategori')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('mata-pelajaran.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
