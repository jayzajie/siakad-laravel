@extends('layouts.app')

@section('title', 'Tambah Jurnal')
@section('page-title', 'Tambah Jurnal Pembelajaran')

@section('content')
<div class="card">
    <form action="{{ route('jurnal.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Kelas *</label>
                <select name="kelas_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Kelas</option>
                    @foreach($kelas as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }} - {{ $k->jurusan->nama }}</option>
                    @endforeach
                </select>
                @error('kelas_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Mata Pelajaran *</label>
                <select name="mata_pelajaran_id" class="w-full px-4 py-2 border rounded-lg" required>
                    <option value="">Pilih Mata Pelajaran</option>
                    @foreach($mapels as $mapel)
                    <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal *</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="w-full px-4 py-2 border rounded-lg" required>
                @error('tanggal')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Jam Ke *</label>
                <input type="number" name="jam_ke" value="{{ old('jam_ke') }}" min="1" max="12" class="w-full px-4 py-2 border rounded-lg" required>
                @error('jam_ke')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Materi *</label>
                <textarea name="materi" rows="4" class="w-full px-4 py-2 border rounded-lg" required>{{ old('materi') }}</textarea>
                @error('materi')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Metode</label>
                <input type="text" name="metode" value="{{ old('metode') }}" placeholder="Contoh: Ceramah, Diskusi" class="w-full px-4 py-2 border rounded-lg">
                @error('metode')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Catatan</label>
                <textarea name="catatan" rows="3" class="w-full px-4 py-2 border rounded-lg">{{ old('catatan') }}</textarea>
                @error('catatan')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('jurnal.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
