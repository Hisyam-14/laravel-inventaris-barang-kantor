@extends('layouts.app')
@section('content')
<div class="card fade-in">
    <div class="card-body">
        <h3 class="mb-4"><i class="bi bi-person"></i> Data karyawan</h3>
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah Karyawan</a>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Jabatan</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawans as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $p->nama_karyawan }}</td>
                    <td>{{ $p->jabatan }}</td>
                    <td class="text-center">{{ $p->kontak }}</td>
                    <td class="text-center">
                        <a href="{{ route('karyawan.edit', $p->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('karyawan.destroy', $p->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data karyawan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection