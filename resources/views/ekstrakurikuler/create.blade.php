@extends('layouts.app')

@section('title', 'Tambah Ekstrakurikuler')
@section('page-title', 'Tambah Ekstrakurikuler')

@section('content')
<div class="card">
    <form action="{{ route('ekstrakurikuler.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Nama Ekstrakurikuler *</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Paskibra" class="w-full px-4 py-2 border rounded-lg" required>
                @error('nama')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Pembina *</label>
                <select name="pembina_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Pembina</option>
                    @foreach($gurus as $guru)
                    <option value="{{ $guru->id }}">{{ $guru->user->name }}</option>
                    @endforeach
                </select>
                @error('pembina_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jadwal</label>
                <input type="text" name="jadwal" value="{{ old('jadwal') }}" placeholder="Contoh: Senin 15:00-17:00" class="w-full px-4 py-2 border rounded-lg">
                @error('jadwal')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Kuota *</label>
                <input type="number" name="kuota" value="{{ old('kuota', 30) }}" min="1" class="w-full px-4 py-2 border rounded-lg" required>
                @error('kuota')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm font-medium">Aktif</span>
                </label>
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('ekstrakurikuler.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
