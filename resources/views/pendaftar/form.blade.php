@extends('layouts.app')

@section('title', 'Pendaftaran Siswa Baru')
@section('page-title', 'Pendaftaran Siswa Baru')

@section('content')
<div class="card max-w-2xl mx-auto">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">SMK Negeri 7 Jakarta</h1>
        <p class="text-gray-600 mt-2">Formulir Pendaftaran Siswa Baru</p>
    </div>

    <form action="{{ route('pendaftar.register') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-input" value="{{ old('nama') }}" required>
            @error('nama')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
            @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">No. Telepon</label>
            <input type="text" name="phone" class="form-input" value="{{ old('phone') }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Jurusan Pilihan</label>
            <select name="jurusan_pilihan" class="form-select" required>
                <option value="">Pilih Jurusan</option>
                @foreach($jurusans as $jurusan)
                    <option value="{{ $jurusan->id }}">{{ $jurusan->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Asal Sekolah</label>
            <input type="text" name="asal_sekolah" class="form-input" value="{{ old('asal_sekolah') }}">
        </div>

        <button type="submit" class="btn btn-primary w-full">Daftar Sekarang</button>
    </form>
</div>
@endsection
