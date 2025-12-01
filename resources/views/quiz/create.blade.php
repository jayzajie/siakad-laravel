@extends('layouts.app')

@section('title', 'Buat Quiz')
@section('page-title', 'Buat Quiz Baru')

@section('content')
<div class="card">
    <form action="{{ route('quiz.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Judul Quiz *</label>
                <input type="text" name="judul" value="{{ old('judul') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('judul')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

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
                <label class="block text-sm font-medium mb-2">Durasi (Menit) *</label>
                <input type="number" name="durasi_menit" value="{{ old('durasi_menit', 60) }}" min="1" class="w-full px-4 py-2 border rounded-lg" required>
                @error('durasi_menit')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Passing Score *</label>
                <input type="number" name="passing_score" value="{{ old('passing_score', 70) }}" min="0" max="100" class="w-full px-4 py-2 border rounded-lg" required>
                @error('passing_score')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Mulai *</label>
                <input type="datetime-local" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('tanggal_mulai')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Selesai *</label>
                <input type="datetime-local" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('tanggal_selesai')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Buat Quiz</button>
            <a href="{{ route('quiz.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
