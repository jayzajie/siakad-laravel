@extends('layouts.app')

@section('title', 'Input Absensi')
@section('page-title', 'Input Absensi')

@section('content')
<div class="card max-w-4xl">
    <form action="{{ route('absensi.input') }}" method="GET" class="mb-6">
        <div class="grid grid-cols-2 gap-4">
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-select" required>
                    <option value="">Pilih Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }} - {{ $k->jurusan->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-input" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Tampilkan</button>
    </form>
</div>

@if(isset($kelas) && isset($tanggal))
<div class="card">
    <div class="card-header">Absensi {{ $kelas->nama }} - {{ date('d/m/Y', strtotime($tanggal)) }}</div>
    
    <form action="{{ route('absensi.store') }}" method="POST">
        @csrf
        <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelas->siswa as $index => $siswa)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->nis }}</td>
                        <td>{{ $siswa->user->name }}</td>
                        <td>
                            <input type="hidden" name="absensi[{{ $index }}][siswa_id]" value="{{ $siswa->id }}">
                            <select name="absensi[{{ $index }}][status]" class="form-select" required>
                                <option value="H" {{ ($existingAbsensi[$siswa->id] ?? '') == 'H' ? 'selected' : '' }}>Hadir</option>
                                <option value="I" {{ ($existingAbsensi[$siswa->id] ?? '') == 'I' ? 'selected' : '' }}>Izin</option>
                                <option value="S" {{ ($existingAbsensi[$siswa->id] ?? '') == 'S' ? 'selected' : '' }}>Sakit</option>
                                <option value="A" {{ ($existingAbsensi[$siswa->id] ?? '') == 'A' ? 'selected' : '' }}>Alpha</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="absensi[{{ $index }}][keterangan]" class="form-input" placeholder="Keterangan">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Simpan Absensi</button>
        </div>
    </form>
</div>
@endif
@endsection
