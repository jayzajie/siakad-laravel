@extends('layouts.app')

@section('title', 'Data Guru')
@section('page-title', 'Data Guru')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <div class="card-header mb-0">Daftar Guru</div>
        <a href="{{ route('guru.create') }}" class="btn btn-primary">Tambah Guru</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Mata Pelajaran</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guru as $g)
                <tr>
                    <td>{{ $g->nip }}</td>
                    <td>{{ $g->user->name }}</td>
                    <td>{{ $g->user->email }}</td>
                    <td>{{ $g->mataPelajaran->nama ?? '-' }}</td>
                    <td>{{ $g->user->phone ?? '-' }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('guru.edit', $g) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form action="{{ route('guru.destroy', $g) }}" method="POST" onsubmit="return confirm('Yakin?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $guru->links() }}
    </div>
</div>
@endsection
