@extends('layouts.app')

@section('title', 'Input Pembayaran SPP')
@section('page-title', 'Input Pembayaran SPP')

@section('content')
<div class="card">
    <form action="{{ route('keuangan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Siswa *</label>
                <select name="siswa_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Siswa</option>
                    @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}">{{ $siswa->user->name }} ({{ $siswa->nis }})</option>
                    @endforeach
                </select>
                @error('siswa_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Bulan *</label>
                <select name="bulan" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Bulan</option>
                    @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $index => $bulan)
                    <option value="{{ $index + 1 }}">{{ $bulan }}</option>
                    @endforeach
                </select>
                @error('bulan')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tahun *</label>
                <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" min="2020" class="w-full px-4 py-2 border rounded-lg" required>
                @error('tahun')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jumlah (Rp) *</label>
                <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="0" class="w-full px-4 py-2 border rounded-lg" required>
                @error('jumlah')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Bayar</label>
                <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" class="w-full px-4 py-2 border rounded-lg">
                @error('tanggal_bayar')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Metode Pembayaran</label>
                <select name="metode" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Pilih Metode</option>
                    <option value="tunai">Tunai</option>
                    <option value="transfer">Transfer</option>
                    <option value="lainnya">Lainnya</option>
                </select>
                @error('metode')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Status *</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="belum">Belum Lunas</option>
                    <option value="lunas">Lunas</option>
                </select>
                @error('status')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Bukti Pembayaran (PDF/JPG/PNG, max 2MB)</label>
                <input type="file" name="bukti" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-4 py-2 border rounded-lg">
                @error('bukti')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('keuangan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
