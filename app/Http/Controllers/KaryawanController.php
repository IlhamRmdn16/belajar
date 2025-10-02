<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
   // Tampilkan semua data
    public function index(Request $request)
    {
        $search = $request->get('search');

        $karyawans = Karyawan::with('divisi')
            ->when($search, function($query, $search) {
                return $query->where('nama', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('jabatan', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(5);

        return view('karyawan.index', compact('karyawans', 'search'));
    }

    // Form tambah data
    public function create()
    {
        $divisis = Divisi::all();
        return view('karyawan.create', compact('divisis'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:karyawans',
            'jabatan' => 'required',
            'alamat' => 'nullable',
            'divisi_id' => 'required|exists:divisis,id',
        ]);

        Karyawan::create($request->all());

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan');
    }

    // Form edit
    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $divisis = Divisi::all();

        return view('karyawan.edit', compact('karyawan', 'divisis'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:karyawans,email,' . $id,
            'jabatan' => 'required',
            'alamat' => 'nullable',
            'divisi_id' => 'required|exists:divisis,id',
        ]);

        $karyawan->update($request->all());

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diperbarui');
    }

    // Hapus data
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dihapus');
    }
}
