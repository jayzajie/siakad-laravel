@extends('layouts.app')

@section('title', 'Detail Jurnal')
@section('page-title', 'Detail Jurnal Pembelajaran')

@section('content')
<div class="card">
    <div class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-gray-600">Tanggal</label>
                <p class="font-semibold">{{ $jurnal->tanggal->format('d F Y') }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-600">Jam Ke</label>
                <p class="font-semibold">{{ $jurnal->jam_ke }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-600">Kelas</label>
                <p class="font-semibold">{{ $jurnal->kelas->nama }} - {{ $jurnal->kelas->jurusan->nama }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-600">Mata Pelajaran</label>
                <p class="font-semibold">{{ $jurnal->mataPelajaran->nama }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-600">Guru</label>
                <p class="font-semibold">{{ $jurnal->guru->user->name }}</p>
            </div>
            <div>
                <label class="text-sm text-gray-600">Metode Pembelajaran</label>
                <p class="font-semibold">{{ $jurnal->metode ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="mb-6">
        <label class="text-sm text-gray-600">Materi Pembelajaran</label>
        <div class="mt-2 p-4 bg-gray-50 rounded-lg">
            <p class="whitespace-pre-line">{{ $jurnal->materi }}</p>
        </div>
    </div>

    @if($jurnal->catatan)
    <div class="mb-6">
        <label class="text-sm text-gray-600">Catatan</label>
        <div class="mt-2 p-4 bg-gray-50 rounded-lg">
            <p class="whitespace-pre-line">{{ $jurnal->catatan }}</p>
        </div>
    </div>
    @endif

    <div class="flex gap-3">
        <a href="{{ route('jurnal.index') }}" class="btn btn-secondary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>
</div>
@endsection
