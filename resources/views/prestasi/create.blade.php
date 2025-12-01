@extends('layouts.app')

@section('title', 'Tambah Prestasi')
@section('page-title', 'Tambah Prestasi Siswa')

@section('content')
<div class="card">
    <form action="{{ route('prestasi.store') }}" method="POST" enctype="multipart/form-data">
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
                <label class="block text-sm font-medium mb-2">Jenis *</label>
                <select name="jenis" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Jenis</option>
                    <option value="akademik">Akademik</option>
                    <option value="non-akademik">Non-Akademik</option>
                </select>
                @error('jenis')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Nama Prestasi *</label>
                <input type="text" name="nama_prestasi" value="{{ old('nama_prestasi') }}" placeholder="Contoh: Juara 1 Olimpiade Matematika" class="w-full px-4 py-2 border rounded-lg" required>
                @error('nama_prestasi')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tingkat *</label>
                <select name="tingkat" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Tingkat</option>
                    <option value="sekolah">Sekolah</option>
                    <option value="kecamatan">Kecamatan</option>
                    <option value="kota">Kota/Kabupaten</option>
                    <option value="provinsi">Provinsi</option>
                    <option value="nasional">Nasional</option>
                    <option value="internasional">Internasional</option>
                </select>
                @error('tingkat')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Peringkat *</label>
                <input type="text" name="peringkat" value="{{ old('peringkat') }}" placeholder="Contoh: Juara 1" class="w-full px-4 py-2 border rounded-lg" required>
                @error('peringkat')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal *</label>
                <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('tanggal')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Penyelenggara *</label>
                <input type="text" name="penyelenggara" value="{{ old('penyelenggara') }}" placeholder="Contoh: Dinas Pendidikan DKI Jakarta" class="w-full px-4 py-2 border rounded-lg" required>
                @error('penyelenggara')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Bukti (PDF/JPG/PNG, max 2MB)</label>
                <input type="file" name="bukti" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-4 py-2 border rounded-lg">
                @error('bukti')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('keterangan') }}</textarea>
                @error('keterangan')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('prestasi.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
