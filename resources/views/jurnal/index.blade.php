@extends('layouts.app')

@section('title', 'Jurnal Pembelajaran')
@section('page-title', 'Jurnal Pembelajaran')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold">Daftar Jurnal Mengajar</h3>
        <a href="{{ route('jurnal.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Jurnal
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Jam Ke</th>
                    <th>Materi</th>
                    <th>Metode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jurnals as $jurnal)
                <tr>
                    <td>{{ $jurnal->tanggal->format('d M Y') }}</td>
                    <td>{{ $jurnal->kelas->nama }}</td>
                    <td>{{ $jurnal->mataPelajaran->nama }}</td>
                    <td class="text-center">{{ $jurnal->jam_ke }}</td>
                    <td>{{ Str::limit($jurnal->materi, 50) }}</td>
                    <td>{{ $jurnal->metode ?? '-' }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('jurnal.show', $jurnal) }}" class="btn btn-sm btn-secondary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Detail
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-gray-500">
                        Belum ada jurnal pembelajaran. 
                        <a href="{{ route('jurnal.create') }}" class="text-blue-600 hover:underline">Tambah jurnal pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jurnals->hasPages())
    <div class="mt-4">
        {{ $jurnals->links() }}
    </div>
    @endif
</div>
@endsection
