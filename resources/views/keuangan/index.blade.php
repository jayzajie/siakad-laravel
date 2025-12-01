@extends('layouts.app')

@section('title', 'Keuangan & SPP')
@section('page-title', 'Manajemen Keuangan & SPP')

@section('content')
<div class="mb-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="stat-card">
            <div class="stat-label">Total Tagihan</div>
            <div class="stat-value text-blue-600">Rp {{ number_format($totalTagihan ?? 0, 0, ',', '.') }}</div>
        </div>
        <div class="stat-card" style="border-left-color: #10b981;">
            <div class="stat-label">Sudah Dibayar</div>
            <div class="stat-value text-green-600">Rp {{ number_format($totalDibayar ?? 0, 0, ',', '.') }}</div>
        </div>
        <div class="stat-card" style="border-left-color: #f59e0b;">
            <div class="stat-label">Belum Dibayar</div>
            <div class="stat-value text-yellow-600">Rp {{ number_format($totalBelumBayar ?? 0, 0, ',', '.') }}</div>
        </div>
        <div class="stat-card" style="border-left-color: #ef4444;">
            <div class="stat-label">Tunggakan</div>
            <div class="stat-value text-red-600">Rp {{ number_format($totalTunggakan ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold">Daftar Pembayaran SPP</h3>
        @if(auth()->user()->hasAnyRole(['admin']))
        <a href="{{ route('keuangan.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Input Pembayaran
        </a>
        @endif
    </div>

    <!-- Filter -->
    <div class="mb-4 flex gap-4">
        <select class="px-4 py-2 border rounded-lg" onchange="window.location.href='?status='+this.value">
            <option value="">Semua Status</option>
            <option value="lunas" {{ request('status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
            <option value="belum_lunas" {{ request('status') === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
            <option value="menunggu_verifikasi" {{ request('status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left p-3 border-b">Siswa</th>
                    <th class="text-left p-3 border-b">Kelas</th>
                    <th class="text-left p-3 border-b">Bulan</th>
                    <th class="text-left p-3 border-b">Nominal</th>
                    <th class="text-left p-3 border-b">Tanggal Bayar</th>
                    <th class="text-left p-3 border-b">Status</th>
                    <th class="text-left p-3 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayarans as $pembayaran)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border-b">
                        <div class="font-medium">{{ $pembayaran->siswa->nama }}</div>
                        <div class="text-sm text-gray-500">NIS: {{ $pembayaran->siswa->nis }}</div>
                    </td>
                    <td class="p-3 border-b">{{ $pembayaran->siswa->kelas->nama ?? '-' }}</td>
                    <td class="p-3 border-b">{{ $pembayaran->bulan }} {{ $pembayaran->tahun }}</td>
                    <td class="p-3 border-b font-semibold">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</td>
                    <td class="p-3 border-b text-sm">
                        {{ $pembayaran->tanggal_bayar ? $pembayaran->tanggal_bayar->format('d M Y') : '-' }}
                    </td>
                    <td class="p-3 border-b">
                        @if($pembayaran->status === 'lunas')
                            <span class="badge badge-success">Lunas</span>
                        @elseif($pembayaran->status === 'menunggu_verifikasi')
                            <span class="badge badge-warning">Menunggu Verifikasi</span>
                        @else
                            <span class="badge badge-danger">Belum Lunas</span>
                        @endif
                    </td>
                    <td class="p-3 border-b">
                        <div class="flex gap-2">
                            <a href="{{ route('keuangan.show', $pembayaran) }}" class="text-blue-600 hover:text-blue-800" title="Detail">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                            @if(auth()->user()->isAdmin() && $pembayaran->status === 'menunggu_verifikasi')
                            <form action="{{ route('keuangan.verify', $pembayaran) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800" title="Verifikasi">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-500">
                        Belum ada data pembayaran.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pembayarans->hasPages())
    <div class="mt-6">
        {{ $pembayarans->links() }}
    </div>
    @endif
</div>

<!-- Laporan Keuangan -->
@if(auth()->user()->isAdmin())
<div class="card mt-6">
    <h3 class="text-lg font-semibold mb-4">Laporan Keuangan</h3>
    <div class="flex gap-4">
        <a href="{{ route('keuangan.laporan') }}?periode=bulan_ini" class="btn btn-secondary">
            Laporan Bulan Ini
        </a>
        <a href="{{ route('keuangan.laporan') }}?periode=tahun_ini" class="btn btn-secondary">
            Laporan Tahun Ini
        </a>
        <a href="{{ route('keuangan.laporan') }}?export=excel" class="btn btn-secondary">
            Export Excel
        </a>
    </div>
</div>
@endif
@endsection
