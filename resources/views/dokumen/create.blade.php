@extends('layouts.app')

@section('title', 'Upload Dokumen')
@section('page-title', 'Upload Dokumen Baru')

@section('content')
<div class="card">
    <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Judul Dokumen *</label>
                <input type="text" name="judul" value="{{ old('judul') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('judul')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kategori *</label>
                <select name="kategori" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Kategori</option>
                    <option value="surat">Surat</option>
                    <option value="sk">SK (Surat Keputusan)</option>
                    <option value="laporan">Laporan</option>
                    <option value="lainnya">Lainnya</option>
                </select>
                @error('kategori')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kelas (Opsional)</label>
                <select name="kelas_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }} - {{ $k->jurusan->nama }}</option>
                    @endforeach
                </select>
                @error('kelas_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">File Dokumen * (PDF/DOC/XLS, max 5MB)</label>
                <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx" class="w-full px-4 py-2 border rounded-lg" required>
                @error('file')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_public" value="1" {{ old('is_public') ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm font-medium">Publik (dapat diakses semua)</span>
                </label>
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Upload</button>
            <a href="{{ route('dokumen.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
