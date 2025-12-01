@extends('layouts.app')

@section('title', 'Ekstrakurikuler')
@section('page-title', 'Ekstrakurikuler')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <div class="card-header mb-0">Daftar Ekstrakurikuler</div>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('ekstrakurikuler.create') }}" class="btn btn-primary">Tambah Ekstrakurikuler</a>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($ekskuls as $ekskul)
        <div class="card border-l-4 {{ $ekskul->is_active ? 'border-green-500' : 'border-gray-400' }}">
            <div class="flex justify-between items-start mb-3">
                <h3 class="text-lg font-semibold">{{ $ekskul->nama }}</h3>
                <span class="badge {{ $ekskul->is_active ? 'badge-success' : 'badge-secondary' }}">
                    {{ $ekskul->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <div class="text-sm text-gray-600 mb-2">
                <strong>Pembina:</strong> {{ $ekskul->pembina->user->name }}
            </div>
            
            @if($ekskul->jadwal)
            <div class="text-sm text-gray-600 mb-2">
                <strong>Jadwal:</strong> {{ $ekskul->jadwal }}
            </div>
            @endif

            <div class="text-sm text-gray-600 mb-4">
                <strong>Kuota:</strong> {{ $ekskul->siswa_aktif_count }} / {{ $ekskul->kuota }} siswa
            </div>

            @if($ekskul->deskripsi)
            <p class="text-sm text-gray-600 mb-4">{{ Str::limit($ekskul->deskripsi, 100) }}</p>
            @endif

            <div class="flex gap-2">
                @if(auth()->user()->isSiswa() && $ekskul->is_active)
                    <form action="{{ route('ekstrakurikuler.daftar', $ekskul) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm" {{ $ekskul->isKuotaPenuh() ? 'disabled' : '' }}>
                            {{ $ekskul->isKuotaPenuh() ? 'Kuota Penuh' : 'Daftar' }}
                        </button>
                    </form>
                @endif
                
                <a href="{{ route('ekstrakurikuler.show', $ekskul) }}" class="btn btn-secondary btn-sm">Detail</a>
                
                @if(auth()->user()->isAdmin())
                <a href="{{ route('ekstrakurikuler.edit', $ekskul) }}" class="btn btn-secondary btn-sm">Edit</a>
                <form action="{{ route('ekstrakurikuler.destroy', $ekskul) }}" method="POST" onsubmit="return confirm('Yakin?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $ekskuls->links() }}
    </div>
</div>
@endsection
