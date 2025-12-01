@extends('layouts.app')

@section('title', 'Edit Guru')
@section('page-title', 'Edit Data Guru')

@section('content')
<div class="card">
    <form action="{{ route('guru.update', $guru) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $guru->user->name) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email', $guru->user->email) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $guru->user->phone) }}" class="w-full px-4 py-2 border rounded-lg">
                @error('phone')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">NIP *</label>
                <input type="text" name="nip" value="{{ old('nip', $guru->nip) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('nip')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">NUPTK</label>
                <input type="text" name="nuptk" value="{{ old('nuptk', $guru->nuptk) }}" class="w-full px-4 py-2 border rounded-lg">
                @error('nuptk')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Mata Pelajaran</label>
                <select name="mata_pelajaran_id" class="w-full px-4 py-2 border rounded-lg">
                    <option value="">Pilih Mata Pelajaran</option>
                    @foreach($mapels as $mapel)
                    <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id', $guru->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                        {{ $mapel->nama }}
                    </option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $guru->tanggal_lahir?->format('Y-m-d')) }}" class="w-full px-4 py-2 border rounded-lg">
                @error('tanggal_lahir')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('alamat', $guru->alamat) }}</textarea>
                @error('alamat')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('guru.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
