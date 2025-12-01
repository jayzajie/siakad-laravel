@extends('layouts.app')

@section('title', 'Forum Diskusi')
@section('page-title', 'Forum Diskusi')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold">Daftar Forum Diskusi</h3>
        @if(auth()->user()->hasAnyRole(['admin', 'guru']))
        <a href="{{ route('forum.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Forum Baru
        </a>
        @endif
    </div>

    <div class="space-y-4">
        @forelse($forums as $forum)
        <div class="border rounded-lg p-4 hover:bg-gray-50 transition">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h4 class="font-semibold text-lg mb-2">
                        <a href="{{ route('forum.show', $forum) }}" class="hover:text-blue-600">
                            {{ $forum->judul }}
                        </a>
                    </h4>
                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit($forum->deskripsi, 150) }}</p>
                    <div class="flex gap-4 text-sm text-gray-500">
                        <span>📚 {{ $forum->mataPelajaran->nama }}</span>
                        <span>👤 {{ $forum->creator->name }}</span>
                        <span>💬 {{ $forum->posts_count ?? 0 }} balasan</span>
                        <span>🕐 {{ $forum->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @if($forum->is_active)
                <span class="badge badge-success">Aktif</span>
                @else
                <span class="badge badge-secondary">Ditutup</span>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center py-8 text-gray-500">
            Belum ada forum diskusi. 
            @if(auth()->user()->hasAnyRole(['admin', 'guru']))
            <a href="{{ route('forum.create') }}" class="text-blue-600 hover:underline">Buat forum pertama</a>
            @endif
        </div>
        @endforelse
    </div>

    @if($forums->hasPages())
    <div class="mt-6">
        {{ $forums->links() }}
    </div>
    @endif
</div>
@endsection
