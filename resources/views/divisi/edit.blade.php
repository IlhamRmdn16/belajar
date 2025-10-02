@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Edit Divisi</h2>
    <form action="{{ route('divisi.update', $divisi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_divisi" class="form-label">Nama Divisi</label>
            <input type="text" name="nama_divisi" class="form-control" value="{{ $divisi->nama_divisi }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('divisi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
