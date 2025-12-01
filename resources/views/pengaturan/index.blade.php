@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan Sistem')

@section('content')
<div class="card">
    <h3 class="text-lg font-semibold mb-4">Tahun Ajaran</h3>
    
    <form action="{{ route('pengaturan.tahun-ajaran.store') }}" method="POST" class="mb-6 p-4 bg-gray-50 rounded-lg">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium mb-2">Nama *</label>
                <input type="text" name="nama" placeholder="2024/2025" class="w-full px-4 py-2 border rounded-lg" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Semester *</label>
                <select name="semester" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Mulai *</label>
                <input type="date" name="tanggal_mulai" class="w-full px-4 py-2 border rounded-lg" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Selesai *</label>
                <input type="date" name="tanggal_selesai" class="w-full px-4 py-2 border rounded-lg" required>
            </div>
        </div>

        <div class="mt-4 flex items-center gap-4">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" class="mr-2">
                <span class="text-sm">Set sebagai tahun ajaran aktif</span>
            </label>
            <button type="submit" class="btn btn-primary">Tambah Tahun Ajaran</button>
        </div>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Tahun Ajaran</th>
                    <th>Semester</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tahunAjarans as $ta)
                <tr>
                    <td class="font-semibold">{{ $ta->nama }}</td>
                    <td>{{ $ta->semester }}</td>
                    <td>{{ $ta->tanggal_mulai->format('d M Y') }} - {{ $ta->tanggal_selesai->format('d M Y') }}</td>
                    <td>
                        @if($ta->is_active)
                        <span class="badge badge-success">Aktif</span>
                        @else
                        <span class="badge badge-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        @if(!$ta->is_active)
                        <form action="{{ route('pengaturan.tahun-ajaran.set-active', $ta) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary">Aktifkan</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-gray-500">Belum ada tahun ajaran</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
