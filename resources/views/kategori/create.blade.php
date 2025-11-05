@extends('layouts.app')

@section('content')
<div class="form-container">
    <h3 class="form-title">Tambah Kategori</h3>
    <form method="POST" action="{{ route('kategori.store') }}" class="form-card">
        @csrf
        <div class="form-group">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" placeholder="Masukkan nama kategori">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection