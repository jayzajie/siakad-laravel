@extends('layouts.app')

@section('title', 'Edit Quiz')
@section('page-title', 'Edit Quiz')

@section('content')
<div class="card">
    <form action="{{ route('quiz.update', $quiz) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Judul Quiz *</label>
                <input type="text" name="judul" value="{{ old('judul', $quiz->judul) }}" class="w-full px-4 py-2 border rounded-lg" required>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('deskripsi', $quiz->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Mata Pelajaran *</label>
                <select name="mata_pelajaran_id" class="w-full px-4 py-2 border rounded-lg" required>
                    @foreach($mapels as $mapel)
                        <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id', $quiz->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Durasi (Menit) *</label>
                <input type="number" name="durasi_menit" value="{{ old('durasi_menit', $quiz->durasi_menit) }}" class="w-full px-4 py-2 border rounded-lg" min="1" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Passing Score (%) *</label>
                <input type="number" name="passing_score" value="{{ old('passing_score', $quiz->passing_score) }}" class="w-full px-4 py-2 border rounded-lg" min="0" max="100" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Mulai *</label>
                <input type="datetime-local" name="tanggal_mulai" value="{{ old('tanggal_mulai', $quiz->tanggal_mulai?->format('Y-m-d\TH:i')) }}" class="w-full px-4 py-2 border rounded-lg" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Selesai *</label>
                <input type="datetime-local" name="tanggal_selesai" value="{{ old('tanggal_selesai', $quiz->tanggal_selesai?->format('Y-m-d\TH:i')) }}" class="w-full px-4 py-2 border rounded-lg" required>
            </div>

            <div class="md:col-span-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $quiz->is_active) ? 'checked' : '' }}>
                    <span class="text-sm">Quiz Aktif</span>
                </label>
            </div>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Update Quiz
            </button>
            <a href="{{ route('quiz.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<!-- Questions List -->
<div class="card mt-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold">Daftar Soal ({{ $quiz->questions->count() }})</h3>
        <a href="{{ route('quiz.add-question', $quiz) }}" class="btn btn-primary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Soal
        </a>
    </div>

    @if($quiz->questions->count() > 0)
    <div class="space-y-3">
        @foreach($quiz->questions as $index => $question)
        <div class="border rounded-lg p-4">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <p class="font-medium">{{ $index + 1 }}. {{ $question->pertanyaan }}</p>
                    <p class="text-sm text-gray-600 mt-1">Tipe: {{ ucfirst($question->tipe) }} | Poin: {{ $question->poin }}</p>
                </div>
                <div class="flex gap-2">
                    <button class="text-red-600 hover:text-red-800" onclick="if(confirm('Yakin hapus soal ini?')) document.getElementById('delete-question-{{ $question->id }}').submit()">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                    <form id="delete-question-{{ $question->id }}" action="{{ route('quiz.destroy-question', $question) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-gray-500 text-center py-4">Belum ada soal. Tambahkan soal untuk quiz ini.</p>
    @endif
</div>
@endsection
