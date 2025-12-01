@extends('layouts.app')

@section('title', 'Jadwal ' . $kelas->nama)
@section('page-title', 'Jadwal ' . $kelas->nama . ' - ' . $kelas->jurusan->nama)

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <div>
            <a href="{{ route('jadwal.index') }}" class="text-blue-600 hover:underline text-sm">← Kembali</a>
        </div>
        <a href="{{ route('jadwal.create', ['kelas_id' => $kelas->id]) }}" class="btn btn-primary">Tambah Jadwal</a>
    </div>

    @php
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $groupedJadwal = $jadwals->groupBy('hari');
    @endphp

    <div class="space-y-6">
        @foreach($days as $day)
            @if($groupedJadwal->has($day))
            <div class="card bg-gray-50">
                <h3 class="font-semibold text-lg mb-4">{{ $day }}</h3>
                <div class="space-y-2">
                    @foreach($groupedJadwal[$day] as $jadwal)
                    <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                        <div class="flex-1">
                            <div class="font-medium">{{ $jadwal->mataPelajaran->nama }}</div>
                            <div class="text-sm text-gray-600">
                                {{ $jadwal->guru->user->name }} • {{ $jadwal->ruangan ?? 'Ruang belum ditentukan' }}
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-sm font-medium text-blue-600">
                                {{ date('H:i', strtotime($jadwal->jam_mulai)) }} - {{ date('H:i', strtotime($jadwal->jam_selesai)) }}
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('jadwal.edit', $jadwal) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('jadwal.destroy', $jadwal) }}" method="POST" onsubmit="return confirm('Yakin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    </div>
</div>
@endsection
