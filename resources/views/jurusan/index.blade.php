@extends('layouts.app')

@section('title', 'Data Jurusan')
@section('page-title', 'Data Jurusan')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <div class="card-header mb-0">Daftar Jurusan</div>
        <a href="{{ route('jurusan.create') }}" class="btn btn-primary">Tambah Jurusan</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($jurusans as $jurusan)
        <div class="card border-l-4 border-blue-500">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <div class="text-sm text-gray-600">{{ $jurusan->kode }}</div>
                    <h3 class="text-lg font-semibold">{{ $jurusan->nama }}</h3>
                </div>
                <span class="badge badge-info">{{ $jurusan->kelas_count }} kelas</span>
            </div>
            
            @if($jurusan->kepala_jurusan)
            <div class="text-sm text-gray-600 mb-2">
                <strong>Kepala Jurusan:</strong> {{ $jurusan->kepala_jurusan }}
            </div>
            @endif

            @if($jurusan->deskripsi)
            <p class="text-sm text-gray-600 mb-4">{{ Str::limit($jurusan->deskripsi, 100) }}</p>
            @endif

            <div class="flex gap-2">
                <a href="{{ route('jurusan.edit', $jurusan) }}" class="btn btn-secondary btn-sm">Edit</a>
                <form action="{{ route('jurusan.destroy', $jurusan) }}" method="POST" onsubmit="return confirm('Yakin?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $jurusans->links() }}
    </div>
</div>
@endsection
