@extends('layouts.app')

@section('title', 'Rapor Elektronik')
@section('page-title', 'Rapor Elektronik')

@section('content')
<div class="card">
    <div class="mb-6">
        <h3 class="text-xl font-semibold mb-2">{{ $siswa->user->name }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div>
                <span class="text-gray-600">NIS:</span>
                <span class="font-medium">{{ $siswa->nis }}</span>
            </div>
            <div>
                <span class="text-gray-600">Kelas:</span>
                <span class="font-medium">{{ $siswa->kelas->nama }}</span>
            </div>
            <div>
                <span class="text-gray-600">Tahun Ajaran:</span>
                <span class="font-medium">{{ $siswa->kelas->tahunAjaran->nama }}</span>
            </div>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mata Pelajaran</th>
                    <th>KKM</th>
                    <th>Nilai</th>
                    <th>Predikat</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapNilai as $index => $nilai)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $nilai['mapel'] }}</td>
                    <td>{{ $nilai['kkm'] }}</td>
                    <td class="font-semibold">{{ $nilai['nilai'] }}</td>
                    <td><span class="badge badge-info">{{ $nilai['predikat'] }}</span></td>
                    <td>
                        @if($nilai['keterangan'] == 'Tuntas')
                        <span class="badge badge-success">{{ $nilai['keterangan'] }}</span>
                        @else
                        <span class="badge badge-danger">{{ $nilai['keterangan'] }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-gray-500">Belum ada nilai</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex gap-3">
        <a href="{{ route('rapor.download-pdf', $siswa) }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Download PDF
        </a>
        @if(auth()->user()->hasAnyRole(['admin', 'guru']))
        <a href="{{ route('rapor.index') }}" class="btn btn-secondary">Kembali</a>
        @endif
    </div>
</div>
@endsection
