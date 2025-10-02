@extends('layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Daftar Karyawan</h2>

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
            + Tambah Karyawan
        </a>

        <form action="{{ route('karyawan.index') }}" method="GET" class="d-flex" style="max-width: 300px;">
            <input type="text" name="search" class="form-control me-2"
                   placeholder="Cari karyawan..."
                   value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Divisi</th>
                <th>Jabatan</th>
                <th>Alamat</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($karyawans as $i => $karyawan)
                <tr>
                    <td>{{ $karyawans->firstItem() + $i }}</td>
                    <td>{{ $karyawan->nama }}</td>
                    <td>{{ $karyawan->email }}</td>
                    <td>{{ $karyawan->divisi->nama_divisi ?? '-' }}</td>
                    <td>{{ $karyawan->jabatan }}</td>
                    <td>{{ $karyawan->alamat }}</td>
                    <td>
                        <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <!-- Tombol Hapus (memicu modal) -->
<button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $karyawan->id }}">
    Hapus
</button>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="modalHapus{{ $karyawan->id }}" tabindex="-1" aria-labelledby="modalHapusLabel{{ $karyawan->id }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalHapusLabel{{ $karyawan->id }}">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus <strong>{{ $karyawan->nama }}</strong>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <form action="{{ route('karyawan.destroy',$karyawan->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </form>
      </div>
    </div>
  </div>
</div>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Tidak ada data karyawan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-end">
        {{ $karyawans->appends(['search' => $search])->links() }}
    </div>
</div>
@endsection
