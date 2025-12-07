<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prodi;

class ProdiController extends Controller
{
    // Menampilkan semua data prodi
    public function index()
    {
        $prodis = Prodi::all();
        return view('prodi.index', compact('prodis'));
    }

    // Menampilkan form tambah prodi
    public function create()
    {
        return view('prodi.create');
    }

    // Menyimpan data prodi baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_prodi' => 'required|string|max:100',
        ]);

        Prodi::create([
            'nama_prodi' => $request->nama_prodi,
        ]);

        return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $prodi = Prodi::findOrFail($id);
        return view('prodi.edit', compact('prodi'));
    }

    // Update data prodi
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_prodi' => 'required|string|max:100',
        ]);

        $prodi = Prodi::findOrFail($id);
        $prodi->update([
            'nama_prodi' => $request->nama_prodi,
        ]);

        return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil diperbarui');
    }

    // Hapus data prodi
    public function destroy($id)
    {
        $prodi = Prodi::findOrFail($id);
        $prodi->delete();

        return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil dihapus');
    }

    // Menampilkan detail prodi
    public function show($id)
    {
        $prodi = Prodi::findOrFail($id);
        return view('prodi.show', compact('prodi'));
    }
}
