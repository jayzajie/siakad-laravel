@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')
@section('page-title', 'Edit Mata Pelajaran')

@section('content')
<div class="card">
    <form action="{{ route('mata-pelajaran.update', $mataPelajaran) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Kode *</label>
                <input type="text" name="kode" value="{{ old('kode', $mataPelajaran->kode) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('kode')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Nama Mata Pelajaran *</label>
                <input type="text" name="nama" value="{{ old('nama', $mataPelajaran->nama) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('nama')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">KKM *</label>
                <input type="number" name="kkm" value="{{ old('kkm', $mataPelajaran->kkm) }}" min="0" max="100" class="w-full px-4 py-2 border rounded-lg" required>
                @error('kkm')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kategori *</label>
                <select name="kategori" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Kategori</option>
                    <option value="wajib" {{ old('kategori', $mataPelajaran->kategori) == 'wajib' ? 'selected' : '' }}>Wajib</option>
                    <option value="pilihan" {{ old('kategori', $mataPelajaran->kategori) == 'pilihan' ? 'selected' : '' }}>Pilihan</option>
                </select>
                @error('kategori')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('mata-pelajaran.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
