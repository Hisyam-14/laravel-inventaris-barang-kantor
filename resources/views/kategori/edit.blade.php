@extends('layouts.app')

@section('content')
<div class="form-container">
    <h3 class="form-title">Edit Kategori</h3>

    <form method="POST" action="{{ route('kategori.update', $kategori->id) }}" class="form-card">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" value="{{ $kategori->nama_kategori }}">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection