@extends('layouts.app')
@section('content')
<div class="form-container">
    <h3 class="form-title">Tambah Petugas</h3>

    <form action="{{ route('karyawan.store') }}" method="POST" class="form-card">
        @csrf
        <div class="form-group">
            <label>Nama Petugas</label>
            <input type="text" name="nama_karyawan" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Kontak</label>
            <input type="text" name="kontak" class="form-control" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>

@endsection