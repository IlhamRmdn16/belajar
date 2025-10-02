@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Edit Karyawan</h2>
    <form action="{{ route('karyawan.update',$karyawan->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $karyawan->nama }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $karyawan->email }}" class="form-control" required>
        </div>
        <div class="mb-3">
        <select name="divisi_id" class="form-select" required>
    @foreach ($divisis as $divisi)
        <option value="{{ $divisi->id }}" {{ $karyawan->divisi_id == $divisi->id ? 'selected' : '' }}>
            {{ $divisi->nama_divisi }}
        </option>
    @endforeach
</select>
</div>
        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" value="{{ $karyawan->jabatan }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $karyawan->alamat }}</textarea>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
