@extends('layouts.app')
@section('content')
<div class="form-container">
    <h3 class="form-title">Edit Data Karyawan</h3>

    <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nama Karyawan</label>
            <input type="text" name="nama_karyawan" class="form-control" value="{{ $karyawan->nama_karyawan }}" required>
        </div>
        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" value="{{ $karyawan->jabatan }}" required>
        </div>
        <div class="form-group">
            <label>Kontak</label>
            <input type="text" name="kontak" class="form-control" value="{{ $karyawan->kontak }}" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>


@endsection