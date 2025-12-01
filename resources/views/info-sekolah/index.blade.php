@extends('layouts.app')

@section('title', 'Info Sekolah')
@section('page-title', 'Informasi Sekolah')

@section('content')
<div class="card">
    <form action="{{ route('info-sekolah.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Nama Sekolah *</label>
                <input type="text" name="nama_sekolah" value="{{ $info->nama_sekolah ?? '' }}" class="w-full px-4 py-2 border rounded-lg" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">NPSN *</label>
                <input type="text" name="npsn" value="{{ $info->npsn ?? '' }}" class="w-full px-4 py-2 border rounded-lg" required>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Alamat *</label>
                <textarea name="alamat" rows="3" class="w-full px-4 py-2 border rounded-lg" required>{{ $info->alamat ?? '' }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Telepon</label>
                <input type="text" name="telepon" value="{{ $info->telepon ?? '' }}" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Email</label>
                <input type="email" name="email" value="{{ $info->email ?? '' }}" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Website</label>
                <input type="url" name="website" value="{{ $info->website ?? '' }}" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kepala Sekolah</label>
                <input type="text" name="kepala_sekolah" value="{{ $info->kepala_sekolah ?? '' }}" class="w-full px-4 py-2 border rounded-lg">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Visi</label>
                <textarea name="visi" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ $info->visi ?? '' }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Misi</label>
                <textarea name="misi" rows="4" class="w-full px-4 py-2 border rounded-lg">{{ $info->misi ?? '' }}</textarea>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
