@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('page-title', 'Jadwal Pelajaran')

@section('content')
<div class="card">
    <div class="card-header">Pilih Kelas untuk Melihat Jadwal</div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($kelas as $k)
        <a href="{{ route('jadwal.show', $k) }}" class="card hover:shadow-lg transition-shadow border-l-4 border-blue-500">
            <h3 class="text-lg font-semibold">{{ $k->nama }}</h3>
            <div class="text-sm text-gray-600">{{ $k->jurusan->nama }}</div>
            <div class="text-sm text-gray-600 mt-2">Tingkat {{ $k->tingkat }}</div>
        </a>
        @endforeach
    </div>
</div>
@endsection
