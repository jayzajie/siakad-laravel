@extends('layouts.app')

@section('title', 'Input Nilai')
@section('page-title', 'Input Nilai')

@section('content')
<div class="card max-w-4xl">
    <form action="{{ route('nilai.input') }}" method="GET" class="mb-6">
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
                <label class="form-label">Mata Pelajaran</label>
                <select name="mata_pelajaran_id" class="form-select" required>
                    <option value="">Pilih Mata Pelajaran</option>
                    @foreach($mapels as $mapel)
                        <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Tampilkan</button>
    </form>
</div>

@if(isset($kelas) && isset($mapel))
<div class="card">
    <div class="card-header">Input Nilai {{ $mapel->nama }} - {{ $kelas->nama }}</div>
    
    <form action="{{ route('nilai.store') }}" method="POST">
        @csrf
        <input type="hidden" name="mata_pelajaran_id" value="{{ $mapel->id }}">
        <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaran->id }}">

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelas->siswa as $index => $siswa)
                    @php
                        $nilai = $existingNilai[$siswa->id] ?? null;
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->nis }}</td>
                        <td>{{ $siswa->user->name }}</td>
                        <td>
                            <input type="hidden" name="nilai[{{ $index }}][siswa_id]" value="{{ $siswa->id }}">
                            <input type="number" name="nilai[{{ $index }}][nilai_tugas]" class="form-input" 
                                   value="{{ $nilai->nilai_tugas ?? '' }}" min="0" max="100" step="0.01">
                        </td>
                        <td>
                            <input type="number" name="nilai[{{ $index }}][nilai_uts]" class="form-input" 
                                   value="{{ $nilai->nilai_uts ?? '' }}" min="0" max="100" step="0.01">
                        </td>
                        <td>
                            <input type="number" name="nilai[{{ $index }}][nilai_uas]" class="form-input" 
                                   value="{{ $nilai->nilai_uas ?? '' }}" min="0" max="100" step="0.01">
                        </td>
                        <td class="font-medium">{{ $nilai->nilai_akhir ?? '-' }}</td>
                        <td>
                            @if($nilai && $nilai->grade)
                                <span class="badge badge-{{ $nilai->grade == 'A' ? 'success' : 'info' }}">{{ $nilai->grade }}</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Simpan Nilai</button>
        </div>
    </form>
</div>
@endif
@endsection
