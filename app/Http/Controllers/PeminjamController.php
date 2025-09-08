<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    /**
     * Tampilkan semua data peminjam
     */
    public function index()
    {
        $peminjam = Peminjam::all();
        return view('peminjam.index', compact('peminjam'));
    }

    /**
     * Tampilkan form tambah peminjam
     */
    public function create()
    {
        return view('peminjam.create');
    }

    /**
     * Simpan data peminjam baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kelas' => 'nullable',
            'jurusan' => 'nullable',
            'no_hp' => 'nullable',
        ]);

        Peminjam::create($request->all());
        return redirect()->route('peminjam.index')->with('success', 'Data peminjam berhasil ditambahkan');
    }

    /**
     * Tampilkan form edit data peminjam
     */
    public function edit(Peminjam $peminjam)
    {
        return view('peminjam.edit', compact('peminjam'));
    }

    /**
     * Update data peminjam
     */
    public function update(Request $request, Peminjam $peminjam)
    {
        $request->validate([
            'nama' => 'required',
            'kelas' => 'nullable',
            'jurusan' => 'nullable',
            'no_hp' => 'nullable',
        ]);

        $peminjam->update($request->all());
        return redirect()->route('peminjam.index')->with('success', 'Data peminjam berhasil diperbarui');
    }

    /**
     * Hapus data peminjam
     */
    public function destroy(Peminjam $peminjam)
    {
        $peminjam->delete();
        return redirect()->route('peminjam.index')->with('success', 'Data peminjam berhasil dihapus');
    }
}