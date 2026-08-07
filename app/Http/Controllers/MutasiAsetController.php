<?php

namespace App\Http\Controllers;

use App\Models\MutasiAset;
use App\Models\PenempatanAset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function activity;

class MutasiAsetController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $search = $request->search;

        $mutasiAset = MutasiAset::when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_mutasi', 'like', "%{$search}%")
                      ->orWhere('jenis_aset', 'like', "%{$search}%")
                      ->orWhere('kode_aset', 'like', "%{$search}%")
                      ->orWhere('nama_aset', 'like', "%{$search}%")
                      ->orWhere('lokasi_lama', 'like', "%{$search}%")
                      ->orWhere('lokasi_baru', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('mutasi_aset.index', compact('mutasiAset', 'search'));
    }

    // ================= CREATE =================
    public function create()
    {
        // Generate No Mutasi
        $last = MutasiAset::latest('id')->first();

        if ($last) {
            $urut = (int) substr($last->no_mutasi, -3) + 1;
        } else {
            $urut = 1;
        }

        $noMutasi = 'MTS-AST-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

        $aset = PenempatanAset::orderBy('kode_aset')
            ->get([
                'kode_aset',
                'nama_aset',
                'jenis_aset',
                'lokasi'
            ]);

        return view('mutasi_aset.create', compact('aset', 'noMutasi'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'kode_aset'      => 'required',
            'lokasi_baru'    => 'required|string',
            'tanggal_mutasi' => 'required|date',
        ],[
            'kode_aset.required'      => 'Kode aset wajib dipilih.',
            'lokasi_baru.required'    => 'Lokasi baru wajib diisi.',
            'tanggal_mutasi.required' => 'Tanggal mutasi wajib diisi.',
        ]);

        $penempatan = PenempatanAset::where('kode_aset', $request->kode_aset)->first();

    if (!$penempatan) {
        return back()->withInput()
            ->with('error', 'Data penempatan aset tidak ditemukan.');
    }

    // ================= Generate No Mutasi =================
    $last = MutasiAset::latest('id')->first();

    if ($last) {
        $urut = (int) substr($last->no_mutasi, -3) + 1;
    } else {
        $urut = 1;
    }

    $noMutasi = 'MTS-AST-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

    // ================= Simpan =================
    $data = MutasiAset::create([
        'no_mutasi'       => $noMutasi,
        'jenis_aset'      => $penempatan->jenis_aset,
        'kode_aset'       => $penempatan->kode_aset,
        'nama_aset'       => $penempatan->nama_aset,
        'lokasi_lama'     => $penempatan->lokasi,
        'lokasi_baru'     => $request->lokasi_baru,
        'tanggal_mutasi'  => $request->tanggal_mutasi,
    ]);

    activity()
        ->causedBy(Auth::user())
        ->performedOn($data)
        ->withProperties([
            'no_mutasi' => $data->no_mutasi,
            'kode_aset' => $data->kode_aset,
            'nama_aset' => $data->nama_aset,
        ])
        ->log('Menambahkan data mutasi aset');

    return redirect()->route('mutasi_aset.index')
        ->with('success', 'Mutasi Aset berhasil ditambahkan');
    }

    // ================= EDIT =================
public function edit(int $id)
{
    $data = MutasiAset::findOrFail($id);

    $aset = PenempatanAset::orderBy('kode_aset')
        ->get([
            'kode_aset',
            'nama_aset',
            'jenis_aset',
            'lokasi'
        ]);

    return view('mutasi_aset.edit', compact('data', 'aset'));
}

    // ================= UPDATE =================
public function update(Request $request, int $id)
{
    $data = MutasiAset::findOrFail($id);

    $request->validate([
        'kode_aset'      => 'required',
        'lokasi_baru'    => 'required|string',
        'tanggal_mutasi' => 'required|date',
    ]);

    $penempatan = PenempatanAset::where('kode_aset', $request->kode_aset)->first();

    if (!$penempatan) {
        return back()->withInput()
            ->with('error', 'Data penempatan aset tidak ditemukan.');
    }

    $lokasiLama = $data->lokasi_baru;

    $data->update([
        'jenis_aset'      => $penempatan->jenis_aset,
        'kode_aset'       => $penempatan->kode_aset,
        'nama_aset'       => $penempatan->nama_aset,
        'lokasi_lama'     => $lokasiLama,
        'lokasi_baru'     => $request->lokasi_baru,
        'tanggal_mutasi'  => $request->tanggal_mutasi,
    ]);

    // Update lokasi penempatan
    $penempatan->update([
        'lokasi' => $request->lokasi_baru,
    ]);

    activity()
        ->causedBy(Auth::user())
        ->performedOn($data)
        ->log('Mengedit data mutasi aset');

    return redirect()->route('mutasi_aset.index')
        ->with('success', 'Mutasi Aset berhasil diperbarui');
}

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $data = MutasiAset::findOrFail($id);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->log('Menghapus data mutasi aset');

        $data->delete();

        return redirect()->route('mutasi_aset.index')
            ->with('success', 'Mutasi Aset berhasil dihapus');
    }

    // ================= SHOW =================
    public function show(int $id)
    {
        $data = MutasiAset::findOrFail($id);
        return view('mutasi_aset.show', compact('data'));
    }

    
}