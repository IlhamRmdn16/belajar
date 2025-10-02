@extends('layout')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Divisi</h2>
        <a href="{{ route('divisi.create') }}" class="btn btn-primary">+ Tambah Divisi</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Divisi</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($divisis as $index => $divisi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $divisi->nama_divisi }}</td>
                    <td>
                        <a href="{{ route('divisi.edit', $divisi->id) }}" class="btn btn-sm btn-warning">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('divisi.destroy', $divisi->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus divisi ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fa fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
