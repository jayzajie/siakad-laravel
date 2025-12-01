@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('page-title', 'Mata Pelajaran')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <div class="card-header mb-0">Daftar Mata Pelajaran</div>
        <a href="{{ route('mata-pelajaran.create') }}" class="btn btn-primary">Tambah Mata Pelajaran</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>KKM</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mapels as $mapel)
                <tr>
                    <td>{{ $mapel->kode }}</td>
                    <td>{{ $mapel->nama }}</td>
                    <td>{{ $mapel->kkm }}</td>
                    <td>
                        <span class="badge badge-{{ $mapel->kategori == 'wajib' ? 'success' : 'info' }}">
                            {{ ucfirst($mapel->kategori) }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('mata-pelajaran.edit', $mapel) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form action="{{ route('mata-pelajaran.destroy', $mapel) }}" method="POST" onsubmit="return confirm('Yakin?')">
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
        {{ $mapels->links() }}
    </div>
</div>
@endsection
