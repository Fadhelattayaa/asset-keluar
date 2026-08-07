<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    // ✅ TAMPILKAN SEMUA DATA + FITUR PENCARIAN
    public function index(Request $request)
    {
        // Ambil input pencarian
        $search = $request->input('search');

        // Ambil data peminjam dengan filter jika ada kata kunci
        $peminjams = Peminjam::when($search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('kontak', 'like', "%{$search}%")
                      ->orWhere('instansi', 'like', "%{$search}%")
                      ->orWhere('alamat', 'like', "%{$search}%");
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('peminjam.index', compact('peminjams'));
    }

    // ✅ FORM TAMBAH
    public function create()
    {
        return view('peminjam.create');
    }

    // ✅ SIMPAN DATA BARU
    public function store(Request $request)
    {
        $request->validate([
        'nama' => 'required|string|max:255',
        'kontak' => 'required|string|max:255',
        'instansi' => 'nullable|string|max:255',
        'alamat' => 'required|string',
    ], 
    [
        'nama.required' => 'Nama wajib diisi.',
        'kontak.required' => 'Kontak wajib diisi.',
        'alamat.required' => 'Alamat wajib diisi.',
    ]
);


        Peminjam::create($request->all());

        return redirect()->route('peminjam.index')->with('success', 'Data peminjam berhasil ditambahkan.');
    }

    // ✅ FORM EDIT
    public function edit(Peminjam $peminjam)
    {
        return view('peminjam.edit', compact('peminjam'));
    }

    // ✅ UPDATE DATA
    public function update(Request $request, Peminjam $peminjam)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:255',
            'instansi' => 'nullable|string|max:255',
            'alamat' => 'required|string',
        ]);

        $peminjam->update($request->all());

        return redirect()->route('peminjam.index')->with('success', 'Data peminjam berhasil diperbarui.');
    }

    // ✅ HAPUS DATA
    public function destroy(Peminjam $peminjam)
    {
        $peminjam->delete();
        return redirect()->route('peminjam.index')->with('success', 'Data peminjam berhasil dihapus.');
    }

    // ✅ TAMPILKAN DETAIL
    public function show(int $id)
    {
        $peminjam = Peminjam::findOrFail($id);
        return view('peminjam.show', compact('peminjam'));
    }
}
