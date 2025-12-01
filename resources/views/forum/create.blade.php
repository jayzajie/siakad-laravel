@extends('layouts.app')

@section('title', 'Buat Forum')
@section('page-title', 'Buat Forum Diskusi Baru')

@section('content')
<div class="card">
    <form action="{{ route('forum.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Judul Forum *</label>
                <input type="text" name="judul" value="{{ old('judul') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('judul')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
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

            <div>
                <label class="block text-sm font-medium mb-2">Mata Pelajaran (Opsional)</label>
                <select name="mata_pelajaran_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Umum</option>
                    @foreach($mapels as $mapel)
                    <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border rounded-lg">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Buat Forum</button>
            <a href="{{ route('forum.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
