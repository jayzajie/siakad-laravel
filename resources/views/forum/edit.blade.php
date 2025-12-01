@extends('layouts.app')

@section('title', 'Edit Forum')
@section('page-title', 'Edit Forum Diskusi')

@section('content')
<div class="card">
    <form action="{{ route('forum.update', $forum) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Judul Forum *</label>
                <input type="text" name="judul" value="{{ old('judul', $forum->judul) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('judul')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border rounded-lg">{{ old('deskripsi', $forum->deskripsi) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Kelas (Opsional)</label>
                    <select name="kelas_id" class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $forum->kelas_id) == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Mata Pelajaran (Opsional)</label>
                    <select name="mata_pelajaran_id" class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Semua Mapel</option>
                        @foreach($mapels as $mapel)
                            <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id', $forum->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $forum->is_active) ? 'checked' : '' }}>
                    <span class="text-sm">Forum Aktif</span>
                </label>
            </div>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Update Forum
            </button>
            <a href="{{ route('forum.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
