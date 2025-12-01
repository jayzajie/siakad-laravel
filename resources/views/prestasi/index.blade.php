@extends('layouts.app')

@section('title', 'Prestasi Siswa')
@section('page-title', 'Prestasi Siswa')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <div class="card-header mb-0">Daftar Prestasi</div>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('prestasi.create') }}" class="btn btn-primary">Tambah Prestasi</a>
        @endif
    </div>

    <div class="space-y-4">
        @foreach($prestasis as $prestasi)
        <div class="card border-l-4 border-yellow-500">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="text-lg font-semibold">{{ $prestasi->nama_prestasi }}</h3>
                        <span class="badge {{ $prestasi->tingkat_badge }}">
                            {{ ucfirst($prestasi->tingkat) }}
                        </span>
                        <span class="badge badge-{{ $prestasi->jenis == 'akademik' ? 'info' : 'success' }}">
                            {{ ucfirst($prestasi->jenis) }}
                        </span>
                    </div>
                    
                    <div class="text-sm text-gray-600 mb-2">
                        <strong>Siswa:</strong> {{ $prestasi->siswa->user->name }} ({{ $prestasi->siswa->nis }})
                    </div>
                    
                    <div class="text-sm text-gray-600 mb-2">
                        <strong>Peringkat:</strong> {{ $prestasi->peringkat }} • 
                        <strong>Tanggal:</strong> {{ $prestasi->tanggal->format('d/m/Y') }} •
                        <strong>Penyelenggara:</strong> {{ $prestasi->penyelenggara }}
                    </div>

                    @if($prestasi->keterangan)
                    <p class="text-sm text-gray-600">{{ $prestasi->keterangan }}</p>
                    @endif
                </div>

                @if(auth()->user()->isAdmin())
                <div class="flex gap-2">
                    <a href="{{ route('prestasi.edit', $prestasi) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form action="{{ route('prestasi.destroy', $prestasi) }}" method="POST" onsubmit="return confirm('Yakin?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $prestasis->links() }}
    </div>
</div>
@endsection
