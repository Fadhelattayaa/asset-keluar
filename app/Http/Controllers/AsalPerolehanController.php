<?php

namespace App\Http\Controllers;

use App\Models\AsalPerolehan;
use Illuminate\Http\Request;

class AsalPerolehanController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');

    $asalPerolehans = AsalPerolehan::when($search, function ($query, $search) {
        return $query->where('nama_asal_perolehan', 'like', "%{$search}%");
    })
    ->oldest()
    ->paginate(10);

    return view('asal_perolehan.index', compact('asalPerolehans'));
}


    public function create()
    {
        return view('asal_perolehan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_asal_perolehan' => 'required|string|max:255',
        ],
        [
            'nama_asal_perolehan.required' => 'Nama asal perolahan wajib diisi.',
        ]
    );

        AsalPerolehan::create($request->all());
        return redirect()->route('asal_perolehan.index')->with('success', 'Asal perolehan berhasil ditambahkan.');
    }

    public function edit(AsalPerolehan $asal_perolehan)
    {
        return view('asal_perolehan.edit', compact('asal_perolehan'));
    }

    public function update(Request $request, AsalPerolehan $asal_perolehan)
    {
        $request->validate([
            'nama_asal_perolehan' => 'required|string|max:255',
        ]);

        $asal_perolehan->update($request->all());
        return redirect()->route('asal_perolehan.index')->with('success', 'Asal perolehan berhasil diperbarui.');
    }

    public function destroy(AsalPerolehan $asal_perolehan)
    {
        $asal_perolehan->delete();
        return redirect()->route('asal_perolehan.index')->with('success', 'Asal perolehan berhasil dihapus.');
    }

    public function show(AsalPerolehan $asal_perolehan)
    {
    
        return view('asal_perolehan.show', compact('asal_perolehan'));
    }

}
