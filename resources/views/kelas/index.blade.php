@extends('layouts.app')

@section('title', 'Data Kelas')
@section('page-title', 'Data Kelas')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <div class="card-header mb-0">Daftar Kelas</div>
        <div class="flex gap-2">
            <a href="{{ route('kelas.create') }}" class="btn btn-primary">Tambah Kelas</a>
            <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Kelola Jurusan</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($kelas as $k)
        <div class="card border-l-4 border-blue-500">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h3 class="text-lg font-semibold">{{ $k->nama }}</h3>
                    <div class="text-sm text-gray-600">{{ $k->jurusan->nama }}</div>
                    <div class="text-sm text-gray-600">Tingkat {{ $k->tingkat }}</div>
                </div>
                <span class="badge badge-info">{{ $k->siswa_count }} siswa</span>
            </div>

            @if($k->waliKelas)
            <div class="text-sm mb-3">
                <strong>Wali Kelas:</strong> {{ $k->waliKelas->name }}
            </div>
            @endif

            <div class="flex gap-2">
                <a href="{{ route('jadwal.show', $k) }}" class="btn btn-secondary btn-sm">Jadwal</a>
                <a href="{{ route('kelas.edit', $k) }}" class="btn btn-secondary btn-sm">Edit</a>
                <form action="{{ route('kelas.destroy', $k) }}" method="POST" onsubmit="return confirm('Yakin?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $kelas->links() }}
    </div>
</div>
@endsection
