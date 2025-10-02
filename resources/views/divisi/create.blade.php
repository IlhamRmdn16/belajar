@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Tambah Divisi</h2>
    <form action="{{ route('divisi.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_divisi" class="form-label">Nama Divisi</label>
            <input type="text" name="nama_divisi" class="form-control" required placeholder="Masukkan nama divisi">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('divisi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
