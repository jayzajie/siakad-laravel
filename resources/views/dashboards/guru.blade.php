@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard Guru')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card">
        <div class="card-header">Jadwal Hari Ini</div>
        @forelse($jadwalHariIni as $jadwal)
        <div class="flex justify-between items-center py-3 border-b border-gray-100">
            <div>
                <div class="font-medium">{{ $jadwal->mataPelajaran->nama }}</div>
                <div class="text-sm text-gray-600">{{ $jadwal->kelas->nama }} - {{ $jadwal->ruangan }}</div>
            </div>
            <div class="text-sm font-medium text-blue-600">
                {{ date('H:i', strtotime($jadwal->jam_mulai)) }} - {{ date('H:i', strtotime($jadwal->jam_selesai)) }}
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-sm">Tidak ada jadwal hari ini</p>
        @endforelse
    </div>

    <div class="card">
        <div class="card-header">Kelas yang Diajar</div>
        <div class="grid grid-cols-2 gap-3">
            @foreach($kelasDiajar as $kelas)
            <div class="p-4 bg-blue-50 rounded-lg">
                <div class="font-medium">{{ $kelas->nama }}</div>
                <div class="text-sm text-gray-600">{{ $kelas->jurusan->nama }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
    <a href="{{ route('absensi.index') }}" class="card hover:shadow-md transition-shadow">
        <div class="text-center">
            <svg class="w-12 h-12 mx-auto mb-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <div class="font-medium">Input Absensi</div>
        </div>
    </a>
    <a href="{{ route('nilai.index') }}" class="card hover:shadow-md transition-shadow">
        <div class="text-center">
            <svg class="w-12 h-12 mx-auto mb-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <div class="font-medium">Input Nilai</div>
        </div>
    </a>
    <a href="#" class="card hover:shadow-md transition-shadow">
        <div class="text-center">
            <svg class="w-12 h-12 mx-auto mb-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <div class="font-medium">Materi</div>
        </div>
    </a>
</div>
@endsection
