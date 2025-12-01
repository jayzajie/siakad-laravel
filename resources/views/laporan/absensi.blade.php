@extends('layouts.app')

@section('title', 'Laporan Absensi')
@section('page-title', 'Laporan Absensi')

@section('content')
<div class="card">
    <form method="GET" class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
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

            <div>
                <label class="block text-sm font-medium mb-2">Bulan</label>
                <select name="bulan" class="w-full px-4 py-2 border rounded-lg">
                    @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tahun</label>
                <input type="number" name="tahun" value="{{ $tahun }}" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div class="flex items-end">
                <button type="submit" class="btn btn-primary w-full">Tampilkan</button>
            </div>
        </div>
    </form>

    @if($rekap)
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Total</th>
                    <th>Hadir</th>
                    <th>Sakit</th>
                    <th>Izin</th>
                    <th>Alpha</th>
                    <th>% Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekap as $index => $r)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $r->siswa->user->name }}</td>
                    <td>{{ $r->total }}</td>
                    <td><span class="badge badge-success">{{ $r->hadir }}</span></td>
                    <td><span class="badge badge-warning">{{ $r->sakit }}</span></td>
                    <td><span class="badge badge-info">{{ $r->izin }}</span></td>
                    <td><span class="badge badge-danger">{{ $r->alpha }}</span></td>
                    <td>{{ $r->total > 0 ? round(($r->hadir / $r->total) * 100, 1) : 0 }}%</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-gray-500">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
