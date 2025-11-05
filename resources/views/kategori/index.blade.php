@extends('layouts.app')
@section('content')

<div class="card fade-in">
    <div class="card-body">
        <h3 class="mb-4"><i class="bi bi-tags"></i> Data Kategori Barang</h3>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $index => $k)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $k->nama_kategori }}</td>
                    <td class="text-center">
                        <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus kategori ini?')" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data kategori</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection