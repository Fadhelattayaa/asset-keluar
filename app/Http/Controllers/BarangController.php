<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Menampilkan semua data
    public function index(Request $request)
    {
        $search = $request->input('search');
        $barangs = Barang::when($search, function ($query, $search) {
            return $query->where('nama_barang', 'like', "%{$search}%")
                         ->orWhere('kode_barang', 'like', "%{$search}%");
        })
         ->oldest()
        ->paginate(10);

        return view('barang.index', compact('barangs'));
    }

    // Form tambah barang


public function create()
{
    $barangs = Barang::all();
    return view('barang.create', compact('barangs'));
}

public function store(Request $request)
{
    $validation = $request->validate([
        'nama_barang' => 'required',
        'kode_barang' => 'required',
    ], 
    [
        'kode_barang.required' => 'Kode barang wajib diisi.',
        'nama_barang.required' => 'Nama barang wajib diisi.',
    ]
    );

    Barang::create($validation);
    return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
}




public function update(Request $request, $id)
{
    $request->validate([
        'kode_barang' => 'required',
        'nama_barang' => 'required',
    ]);

    $barang = Barang::findOrFail($id);
    $barang->update($request->only(['kode_barang', 'nama_barang']));

    return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
}


public function destroy($id)
{
    $barang = Barang::findOrFail($id);
    $barang->delete();

    return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
}


public function edit($id)
{
    $barang = Barang::findOrFail($id);
    return view('barang.edit', compact('barang'));
}

public function show($id)
{
    $barang = \App\Models\Barang::findOrFail($id);
    return view('barang.show', compact('barang'));
}


}


