@extends('layouts.app')
@section('content')
<div class="card fade-in">
    <div class="card-body">
        <h3 class="mb-4"><i class="bi bi-box"></i> Data Barang</h3>
        <a href="{{ route('barang.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah Barang</a>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $barang)
                <tr>
                    <td class="text-center">{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kategori->nama_kategori }}</td>
                    <td class="text-center">{{ $barang->jumlah }}</td>
                    <td>{{ $barang->lokasi }}</td>
                    <td class="text-center">
                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data barang</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection