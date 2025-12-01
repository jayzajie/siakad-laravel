@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('page-title', 'Tambah Siswa Baru')

@section('content')
<div class="card">
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Data User -->
            <div class="md:col-span-2">
                <h3 class="text-lg font-semibold mb-4 pb-2 border-b">Data Akun</h3>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Password *</label>
                <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg" required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-2 border rounded-lg">
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Data Siswa -->
            <div class="md:col-span-2 mt-4">
                <h3 class="text-lg font-semibold mb-4 pb-2 border-b">Data Siswa</h3>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">NIS *</label>
                <input type="text" name="nis" value="{{ old('nis') }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('nis')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">NISN</label>
                <input type="text" name="nisn" value="{{ old('nisn') }}" class="w-full px-4 py-2 border rounded-lg">
                @error('nisn')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kelas *</label>
                <select name="kelas_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }} - {{ $k->jurusan->nama }}
                        </option>
                    @endforeach
                </select>
                @error('kelas_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="w-full px-4 py-2 border rounded-lg">
                @error('tanggal_lahir')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Data Orang Tua -->
            <div class="md:col-span-2 mt-4">
                <h3 class="text-lg font-semibold mb-4 pb-2 border-b">Data Orang Tua/Wali</h3>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Nama Orang Tua/Wali</label>
                <input type="text" name="nama_ortu" value="{{ old('nama_ortu') }}" class="w-full px-4 py-2 border rounded-lg">
                @error('nama_ortu')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kontak Orang Tua/Wali</label>
                <input type="text" name="kontak_ortu" value="{{ old('kontak_ortu') }}" class="w-full px-4 py-2 border rounded-lg">
                @error('kontak_ortu')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan
            </button>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
