@extends('layouts.app')

@section('title', 'Daftar Pendaftar')
@section('page-title', 'Daftar Pendaftar PSB')

@section('content')
<div class="card">
    <div class="card-header">Daftar Pendaftar</div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Jurusan Pilihan</th>
                    <th>Asal Sekolah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftar as $p)
                <tr>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->phone }}</td>
                    <td>{{ $p->jurusan->nama }}</td>
                    <td>{{ $p->asal_sekolah ?? '-' }}</td>
                    <td>
                        @if($p->status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($p->status == 'approved')
                            <span class="badge badge-success">Disetujui</span>
                        @else
                            <span class="badge badge-danger">Ditolak</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status == 'pending')
                        <div class="flex gap-2">
                            <form action="{{ route('pendaftar.approve', $p) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui pendaftar ini?')">
                                    Setujui
                                </button>
                            </form>
                            <button class="btn btn-danger btn-sm" onclick="showRejectModal({{ $p->id }})">Tolak</button>
                        </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pendaftar->links() }}
    </div>
</div>
@endsection
