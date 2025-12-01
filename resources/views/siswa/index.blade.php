@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <div class="card-header mb-0">Daftar Siswa</div>
        @can('create', App\Models\Siswa::class)
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
        @endcan
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Kontak Ortu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswa as $s)
                <tr>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->user->name }}</td>
                    <td>{{ $s->kelas->nama ?? '-' }}</td>
                    <td>{{ $s->kelas->jurusan->nama ?? '-' }}</td>
                    <td>{{ $s->kontak_ortu ?? '-' }}</td>
                    <td>
                        <div class="flex gap-2">
                            @can('update', $s)
                            <a href="{{ route('siswa.edit', $s) }}" class="btn btn-secondary btn-sm">Edit</a>
                            @endcan
                            @can('delete', $s)
                            <form action="{{ route('siswa.destroy', $s) }}" method="POST" onsubmit="return confirm('Yakin?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $siswa->links() }}
    </div>
</div>
@endsection
