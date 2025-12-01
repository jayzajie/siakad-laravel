@extends('layouts.app')

@section('title', 'Dokumen')
@section('page-title', 'Manajemen Dokumen')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold">Daftar Dokumen</h3>
        @if(auth()->user()->hasAnyRole(['admin', 'guru']))
        <a href="{{ route('dokumen.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Upload Dokumen
        </a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left p-3 border-b">Judul</th>
                    <th class="text-left p-3 border-b">Kategori</th>
                    <th class="text-left p-3 border-b">Ukuran</th>
                    <th class="text-left p-3 border-b">Upload Oleh</th>
                    <th class="text-left p-3 border-b">Tanggal</th>
                    <th class="text-left p-3 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokumens as $dokumen)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border-b">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <span class="font-medium">{{ $dokumen->judul }}</span>
                        </div>
                        @if($dokumen->deskripsi)
                        <p class="text-sm text-gray-500 mt-1 ml-7">{{ Str::limit($dokumen->deskripsi, 80) }}</p>
                        @endif
                    </td>
                    <td class="p-3 border-b">
                        <span class="badge badge-primary">{{ $dokumen->kategori }}</span>
                    </td>
                    <td class="p-3 border-b text-sm text-gray-600">
                        {{ number_format($dokumen->ukuran / 1024, 2) }} KB
                    </td>
                    <td class="p-3 border-b text-sm">{{ $dokumen->uploader->name }}</td>
                    <td class="p-3 border-b text-sm text-gray-600">
                        {{ $dokumen->created_at->format('d M Y') }}
                    </td>
                    <td class="p-3 border-b">
                        <div class="flex gap-2">
                            <a href="{{ route('dokumen.download', $dokumen) }}" class="text-blue-600 hover:text-blue-800" title="Download">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                            </a>
                            @if(auth()->user()->hasAnyRole(['admin']) || auth()->id() === $dokumen->uploaded_by)
                            <form action="{{ route('dokumen.destroy', $dokumen) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500">
                        Belum ada dokumen. 
                        @if(auth()->user()->hasAnyRole(['admin', 'guru']))
                        <a href="{{ route('dokumen.create') }}" class="text-blue-600 hover:underline">Upload dokumen pertama</a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($dokumens->hasPages())
    <div class="mt-6">
        {{ $dokumens->links() }}
    </div>
    @endif
</div>
@endsection
