@extends('layouts.app')

@section('title', 'Laporan Kinerja Siswa')
@section('page-title', 'Laporan Kinerja Siswa')

@section('content')
<div class="card">
    <form method="GET" class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-2">Kelas</label>
                <select name="kelas_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Kelas</option>
                    @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ $selectedKelas == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="btn btn-primary w-full">Tampilkan</button>
            </div>
        </div>
    </form>

    @if($analisis)
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Siswa</th>
                    <th>Rata-rata Nilai</th>
                    <th>% Kehadiran</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>
                @forelse($analisis as $index => $data)
                <tr>
                    <td class="font-semibold">{{ $index + 1 }}</td>
                    <td>{{ $data['siswa']->user->name }}</td>
                    <td class="font-semibold">{{ $data['rata_nilai'] }}</td>
                    <td>{{ $data['kehadiran'] }}%</td>
                    <td>
                        @if($data['kategori'] == 'Sangat Baik')
                        <span class="badge badge-success">{{ $data['kategori'] }}</span>
                        @elseif($data['kategori'] == 'Baik')
                        <span class="badge badge-info">{{ $data['kategori'] }}</span>
                        @elseif($data['kategori'] == 'Cukup')
                        <span class="badge badge-warning">{{ $data['kategori'] }}</span>
                        @else
                        <span class="badge badge-danger">{{ $data['kategori'] }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-gray-500">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($analisis)
    <div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="stat-card">
            <div class="stat-label">Total Siswa</div>
            <div class="stat-value">{{ count($analisis) }}</div>
        </div>
        <div class="stat-card" style="border-left-color: #10b981;">
            <div class="stat-label">Sangat Baik</div>
            <div class="stat-value">{{ collect($analisis)->where('kategori', 'Sangat Baik')->count() }}</div>
        </div>
        <div class="stat-card" style="border-left-color: #3b82f6;">
            <div class="stat-label">Baik</div>
            <div class="stat-value">{{ collect($analisis)->where('kategori', 'Baik')->count() }}</div>
        </div>
        <div class="stat-card" style="border-left-color: #f59e0b;">
            <div class="stat-label">Perlu Perhatian</div>
            <div class="stat-value">{{ collect($analisis)->whereIn('kategori', ['Cukup', 'Kurang'])->count() }}</div>
        </div>
    </div>
    @endif
    @endif
</div>
@endsection
