@extends('layouts.app')

@section('content')
<div class="form-container">
    <h3 class="form-title">Edit Barang</h3>

    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali inputan anda:</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('barang.update', $barang->id) }}" class="form-card">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="kode_barang">Kode Barang</label>
            <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required>
        </div>

        <div class="form-group">
            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
        </div>

        <div class="form-group">
            <label for="kategori_id">Kategori</label>
            <select name="kategori_id" id="kategori_id" required>
                @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @if($barang->kategori_id == $kategori->id) selected @endif>
                    {{ $kategori->nama_kategori }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah</label>
            <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', $barang->jumlah) }}" required>
        </div>

        <div class="form-group">
            <label for="lokasi">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $barang->lokasi) }}" required>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $barang->keterangan) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Update</button>
            <a href="{{ route('barang.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection