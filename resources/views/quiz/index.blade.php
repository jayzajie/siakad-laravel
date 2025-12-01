@extends('layouts.app')

@section('title', 'Quiz & Ujian Online')
@section('page-title', 'Quiz & Ujian Online')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold">Daftar Quiz</h3>
        @if(auth()->user()->hasAnyRole(['admin', 'guru']))
        <a href="{{ route('quiz.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Quiz Baru
        </a>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($quizzes as $quiz)
        <div class="border rounded-lg p-4 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-3">
                <h4 class="font-semibold">{{ $quiz->judul }}</h4>
                @if($quiz->is_active && $quiz->isAvailable())
                <span class="badge badge-success">Tersedia</span>
                @else
                <span class="badge badge-secondary">Ditutup</span>
                @endif
            </div>
            
            <p class="text-sm text-gray-600 mb-3">{{ Str::limit($quiz->deskripsi, 100) }}</p>
            
            <div class="space-y-2 text-sm text-gray-500 mb-4">
                <div>📚 {{ $quiz->mataPelajaran->nama }}</div>
                <div>⏱️ Durasi: {{ $quiz->durasi_menit }} menit</div>
                <div>📊 Passing Score: {{ $quiz->passing_score }}</div>
                <div>📅 {{ $quiz->tanggal_mulai->format('d M Y') }} - {{ $quiz->tanggal_selesai->format('d M Y') }}</div>
            </div>

            @if(auth()->user()->isSiswa())
                @if($quiz->isAvailable())
                <a href="{{ route('quiz.attempt', $quiz) }}" class="btn btn-primary w-full">
                    Mulai Quiz
                </a>
                @else
                <button class="btn btn-secondary w-full" disabled>
                    Tidak Tersedia
                </button>
                @endif
            @else
                <a href="{{ route('quiz.show', $quiz) }}" class="btn btn-secondary w-full">
                    Lihat Detail
                </a>
            @endif
        </div>
        @empty
        <div class="col-span-full text-center py-8 text-gray-500">
            Belum ada quiz.
            @if(auth()->user()->hasAnyRole(['admin', 'guru']))
            <a href="{{ route('quiz.create') }}" class="text-blue-600 hover:underline">Buat quiz pertama</a>
            @endif
        </div>
        @endforelse
    </div>

    @if($quizzes->hasPages())
    <div class="mt-6">
        {{ $quizzes->links() }}
    </div>
    @endif
</div>
@endsection
