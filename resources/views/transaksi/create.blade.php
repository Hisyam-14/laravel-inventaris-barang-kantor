@extends('layouts.app')
@section('content')
<div class="form-container">
    <h3 class="form-title">Tambah Transaksi</h3>

    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan!</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif


    <form method="POST" action="{{ route('transaksi.store') }}" class="form-card">
        @csrf
        <div class="form-group">
            <label>Barang</label>
            <select name="barang_id" class="form-control">
                @foreach($barangs as $barang)
                <option value="{{ $barang->id }}">{{ $barang->nama_barang }} (stok: {{ $barang->jumlah }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Karyawan</label>
            <select name="karyawan_id" class="form-control">
                @foreach($karyawans as $p)
                <option value="{{ $p->id }}">{{ $p->nama_karyawan }} - {{ $p->jabatan }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Jenis Transaksi</label>
            <select name="jenis_transaksi" class="form-control">
                <option value="Peminjaman">Peminjaman</option>
                <option value="Pengembalian">Pengembalian</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection