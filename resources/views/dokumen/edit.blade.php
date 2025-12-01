@extends('layouts.app')

@section('title', 'Edit Dokumen')
@section('page-title', 'Edit Dokumen')

@section('content')
<div class="card">
    <form action="{{ route('dokumen.update', $dokumen) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Judul Dokumen *</label>
                <input type="text" name="judul" value="{{ old('judul', $dokumen->judul) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('judul')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kategori *</label>
                <select name="kategori" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="surat" {{ old('kategori', $dokumen->kategori) === 'surat' ? 'selected' : '' }}>Surat</option>
                    <option value="sk" {{ old('kategori', $dokumen->kategori) === 'sk' ? 'selected' : '' }}>SK</option>
                    <option value="laporan" {{ old('kategori', $dokumen->kategori) === 'laporan' ? 'selected' : '' }}>Laporan</option>
                    <option value="lainnya" {{ old('kategori', $dokumen->kategori) === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kelas (Opsional)</label>
                <select name="kelas_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id', $dokumen->kelas_id) == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">File Dokumen (Kosongkan jika tidak ingin mengganti)</label>
                <input type="file" name="file" class="w-full px-4 py-2 border rounded-lg" accept=".pdf,.doc,.docx,.xls,.xlsx">
                <p class="text-sm text-gray-500 mt-1">File saat ini: {{ basename($dokumen->file_path) }}</p>
                <p class="text-sm text-gray-500">Format: PDF, DOC, DOCX, XLS, XLSX (Max: 5MB)</p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('deskripsi', $dokumen->deskripsi) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_public" value="1" {{ old('is_public', $dokumen->is_public) ? 'checked' : '' }}>
                    <span class="text-sm">Dokumen Publik (dapat diakses semua)</span>
                </label>
            </div>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Update Dokumen
            </button>
            <a href="{{ route('dokumen.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
