@extends('layouts.app')

@section('title', 'Rapor Elektronik')
@section('page-title', 'Rapor Elektronik')

@section('content')
<div class="card">
    <h3 class="text-lg font-semibold mb-6">Pilih Kelas untuk Melihat Rapor</h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($kelas as $k)
        <a href="{{ route('rapor.show', ['siswa' => $k->siswa->first()->id ?? 1]) }}" class="border rounded-lg p-4 hover:shadow-md transition">
            <h4 class="font-semibold mb-2">{{ $k->nama }}</h4>
            <p class="text-sm text-gray-600">{{ $k->jurusan->nama }}</p>
            <p class="text-sm text-gray-500 mt-2">{{ $k->siswa_count ?? 0 }} siswa</p>
        </a>
        @endforeach
    </div>
</div>
@endsection
