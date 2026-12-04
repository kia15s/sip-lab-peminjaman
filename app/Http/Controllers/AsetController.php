<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    // 1. Menampilkan daftar aset (Read)
    public function index()
    {
        $asets = Aset::all();
        return view('asets.index', compact('asets'));
    }

    // 2. Menampilkan form tambah aset (Create)
    public function create()
    {
        return view('asets.create');
    }

    // 3. Menyimpan data aset baru (Store)
    public function store(Request $request)
    {
        $request->validate([
            'nama_perangkat' => 'required',
            'kode_aset' => 'required|unique:asets,kode_aset',
            'kategori' => 'required',
            'durasi_maksimal' => 'required|integer',
        ]);

        Aset::create($request->all());

        return redirect()->route('asets.index')->with('success', 'Perangkat berhasil ditambahkan!');
    }

    // 4. Menampilkan form edit aset (Edit)
    public function edit($id)
    {
        $aset = Aset::findOrFail($id);
        return view('asets.edit', compact('aset'));
    }

    // 5. Menyimpan perubahan data aset (Update)
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_perangkat' => 'required',
            'kode_aset' => 'required|unique:asets,kode_aset,' . $id,
            'kategori' => 'required',
            'durasi_maksimal' => 'required|integer',
        ]);

        $aset = Aset::findOrFail($id);
        $aset->update($request->all());

        return redirect()->route('asets.index')->with('success', 'Perangkat berhasil diperbarui!');
    }

    // 6. Menghapus data aset (Destroy)
    public function destroy($id)
    {
        $aset = Aset::findOrFail($id);
        $aset->delete();

        return redirect()->route('asets.index')->with('success', 'Perangkat berhasil dihapus!');
    }
}