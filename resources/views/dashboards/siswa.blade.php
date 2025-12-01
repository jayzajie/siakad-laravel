@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="stat-card success">
        <div class="stat-value">{{ $absensiStats['H'] ?? 0 }}</div>
        <div class="stat-label">Hadir Bulan Ini</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-value">{{ ($absensiStats['I'] ?? 0) + ($absensiStats['S'] ?? 0) }}</div>
        <div class="stat-label">Izin/Sakit</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-value">{{ $absensiStats['A'] ?? 0 }}</div>
        <div class="stat-label">Alpha</div>
    </div>
</div>

<div class="card">
    <div class="card-header">Nilai Terbaru</div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Mata Pelajaran</th>
                    <th>Tugas</th>
                    <th>UTS</th>
                    <th>UAS</th>
                    <th>Nilai Akhir</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                @forelse($nilaiTerbaru as $nilai)
                <tr>
                    <td>{{ $nilai->mataPelajaran->nama }}</td>
                    <td>{{ $nilai->nilai_tugas ?? '-' }}</td>
                    <td>{{ $nilai->nilai_uts ?? '-' }}</td>
                    <td>{{ $nilai->nilai_uas ?? '-' }}</td>
                    <td class="font-medium">{{ $nilai->nilai_akhir ?? '-' }}</td>
                    <td>
                        @if($nilai->grade)
                            <span class="badge badge-{{ $nilai->grade == 'A' ? 'success' : ($nilai->grade == 'B' ? 'info' : 'warning') }}">
                                {{ $nilai->grade }}
                            </span>
                        @else
                            -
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
</div>
@endsection
