@extends('layouts.app')

@section('title', 'Edit Prestasi')
@section('page-title', 'Edit Prestasi Siswa')

@section('content')
<div class="card">
    <form action="{{ route('prestasi.update', $prestasi) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Siswa *</label>
                <select name="siswa_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Siswa</option>
                    @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}" {{ $prestasi->siswa_id == $siswa->id ? 'selected' : '' }}>
                        {{ $siswa->user->name }} ({{ $siswa->nis }})
                    </option>
                    @endforeach
                </select>
                @error('siswa_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jenis *</label>
                <select name="jenis" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Jenis</option>
                    <option value="akademik" {{ $prestasi->jenis == 'akademik' ? 'selected' : '' }}>Akademik</option>
                    <option value="non-akademik" {{ $prestasi->jenis == 'non-akademik' ? 'selected' : '' }}>Non-Akademik</option>
                </select>
                @error('jenis')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Nama Prestasi *</label>
                <input type="text" name="nama_prestasi" value="{{ old('nama_prestasi', $prestasi->nama_prestasi) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('nama_prestasi')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tingkat *</label>
                <select name="tingkat" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Tingkat</option>
                    @foreach(['sekolah', 'kecamatan', 'kota', 'provinsi', 'nasional', 'internasional'] as $tingkat)
                    <option value="{{ $tingkat }}" {{ $prestasi->tingkat == $tingkat ? 'selected' : '' }}>
                        {{ ucfirst($tingkat) }}
                    </option>
                    @endforeach
                </select>
                @error('tingkat')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Peringkat *</label>
                <input type="text" name="peringkat" value="{{ old('peringkat', $prestasi->peringkat) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('peringkat')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal *</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $prestasi->tanggal->format('Y-m-d')) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('tanggal')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Penyelenggara *</label>
                <input type="text" name="penyelenggara" value="{{ old('penyelenggara', $prestasi->penyelenggara) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('penyelenggara')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Bukti (PDF/JPG/PNG, max 2MB)</label>
                @if($prestasi->bukti_path)
                <div class="text-sm text-gray-600 mb-2">File saat ini: {{ basename($prestasi->bukti_path) }}</div>
                @endif
                <input type="file" name="bukti" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-4 py-2 border rounded-lg">
                @error('bukti')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('keterangan', $prestasi->keterangan) }}</textarea>
                @error('keterangan')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('prestasi.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
