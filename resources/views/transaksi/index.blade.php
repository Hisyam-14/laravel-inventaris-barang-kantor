@extends('layouts.app')
@section('content')
<div class="card fade-in">
    <div class="card-body">
        <h3 class="mb-4"><i class="bi bi-send"></i> Data Transaksi</h3>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah Transaksi</a>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Karyawan</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $index => $transaksi)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $transaksi->barang->nama_barang }}</td>
                    <td>{{ $transaksi->karyawan->nama_karyawan }}</td>
                    <td class="text-center">
                        @if($transaksi->jenis_transaksi == 'Peminjaman')
                        <span class="badge bg-warning text-dark">Peminjaman</span>
                        @else
                        <span class="badge bg-success">Pengembalian</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $transaksi->jumlah }}</td>
                    <td class="text-center">{{ $transaksi->tanggal }}</td>
                    <td class="text-center">
                        <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin hapus transaksi ini?')" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center ">Belum ada data transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection