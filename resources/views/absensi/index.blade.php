@extends('layouts.app')

@section('title', 'Absensi')
@section('page-title', 'Manajemen Absensi')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('absensi.input') }}" class="card hover:shadow-lg transition-shadow">
        <div class="text-center py-8">
            <svg class="w-16 h-16 mx-auto mb-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <h3 class="text-xl font-semibold">Input Absensi</h3>
            <p class="text-gray-600 mt-2">Catat kehadiran siswa per kelas</p>
        </div>
    </a>

    <a href="{{ route('absensi.rekap') }}" class="card hover:shadow-lg transition-shadow">
        <div class="text-center py-8">
            <svg class="w-16 h-16 mx-auto mb-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-xl font-semibold">Rekap Absensi</h3>
            <p class="text-gray-600 mt-2">Lihat rekapitulasi absensi</p>
        </div>
    </a>
</div>
@endsection
