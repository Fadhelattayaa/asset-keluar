<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Barang;
use App\Models\AsalPerolehan;
use Illuminate\Http\Request;
use App\Exports\AssetExport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\Auth;
use function activity;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $assets = Asset::with(['barang', 'asalPerolehan'])
            ->when($search, function ($query, $search) {
                $query->where(function($q) use ($search) {

                    $q->where('register', 'like', "%{$search}%")
                      ->orWhere('kondisi', 'like', "%{$search}%")
                      ->orWhere('keterangan', 'like', "%{$search}%")
                      ->orWhereHas('barang', function ($q2) use ($search) {
                          $q2->where('nama_barang', 'like', "%{$search}%");
                      })
                      ->orWhereHas('barang', function ($q2) use ($search) {
                          $q2->where('kode_barang', 'like', "%{$search}%");
                      })
                      ->orWhereHas('asalPerolehan', function ($q2) use ($search) {
                          $q2->where('nama_asal_perolehan', 'like', "%{$search}%");
                      });
                });
            })
            ->oldest()
            ->get();

        return view('asset.index', compact('assets', 'search'));
    }

    public function create()
    {
        $barang = Barang::all();
        $asalPerolehan = AsalPerolehan::all();
        return view('asset.create', compact('barang', 'asalPerolehan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'merk' => 'required|string',
            'model_type' => 'required|string',
            'kondisi' => 'required|in:baik,kurang baik,rusak berat',
            'bahan' => 'required|string',
            'asal_perolehan_id' => 'required',
            'keterangan' => 'required|in:tersedia,dihibahkan,peminjaman,penempatan',
            'tanggal_perolehan' => 'required|date',
            'no_rangka' => 'nullable|string',
            'no_mesin' => 'nullable|string',
            'no_polisi' => 'nullable|string',
            'no_bpkb' => 'nullable|string',
        ],[
            'barang_id.required' => 'Nama Barang wajib dipilih.',
            'merk.required' => 'Merk wajib diisi.',
            'model_type.required' => 'Model wajib diisi.',
            'kondisi.required' => 'Kondisi wajib dipilih.',
            'bahan.required' => 'Bahan wajib diisi.',
            'asal_perolehan_id.required' => 'Asal Perolehan wajib dipilih.',
            'tanggal_perolehan.required' => 'Tanggal Perolehan wajib diisi.',
        ]);

        $barangId = $request->barang_id;

        $lastRegister = Asset::where('barang_id', $barangId)
            ->orderBy('register', 'desc')
            ->value('register');

        $nextRegister = $lastRegister
            ? str_pad(((int)$lastRegister) + 1, 4, '0', STR_PAD_LEFT)
            : '0001';

        $asset = Asset::create([
            'barang_id' => $barangId,
            'register' => $nextRegister,
            'merk' => $request->merk,
            'model_type' => $request->model_type,
            'kondisi' => $request->kondisi,
            'bahan' => $request->bahan,
            'asal_perolehan_id' => $request->asal_perolehan_id,
            'keterangan' => $request->keterangan,
            'tanggal_perolehan' => $request->tanggal_perolehan,
            'no_rangka' => $request->no_rangka,
            'no_mesin' => $request->no_mesin,
            'no_polisi' => $request->no_polisi,
            'no_bpkb' => $request->no_bpkb,
        ],);
        $asset->load('barang');
        // 🟦 LOG: Menambahkan Asset
        activity()
            ->causedBy(Auth::user())
            ->performedOn($asset)
            ->withProperties([
                'nama_barang'  => $asset->barang->nama_barang ?? null,
                'register' => $asset->register,
                'merk' => $asset->merk,
                'model_type' => $asset->model_type
            ])
            ->log('Menambahkan asset baru');

        return redirect()->route('asset.index')->with('success', 'Data asset berhasil ditambahkan!');
    }

    public function show(Asset $asset)
    {
        $asset->load('barang', 'asalPerolehan', 'assetKeluar.peminjam');
        return view('asset.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $barang = Barang::all();
        $asalPerolehan = AsalPerolehan::all();
        return view('asset.edit', compact('asset', 'barang', 'asalPerolehan'));
    }

    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $request->validate([
            'barang_id' => 'required',
            'merk' => 'required|string',
            'model_type' => 'required|string',
            'kondisi' => 'required|in:baik,kurang baik,rusak berat',
            'bahan' => 'required|string',
            'asal_perolehan_id' => 'required',
            'keterangan' => 'required|in:tersedia,dihibahkan,peminjaman,penempatan',
            'tanggal_perolehan' => 'required|date',
        ]);

        if ($asset->barang_id != $request->barang_id) {
            $lastRegister = Asset::where('barang_id', $request->barang_id)
                ->orderBy('register', 'desc')
                ->value('register');

            $asset->register = $lastRegister
                ? str_pad(((int)$lastRegister) + 1, 4, '0', STR_PAD_LEFT)
                : '0001';
        }

        $asset->barang_id = $request->barang_id;
        $asset->model_type = $request->model_type;
        $asset->merk = $request->merk;
        $asset->bahan = $request->bahan;
        $asset->kondisi = $request->kondisi;
        $asset->asal_perolehan_id = $request->asal_perolehan_id;
        $asset->keterangan = $request->keterangan;
        $asset->tanggal_perolehan = $request->tanggal_perolehan;

        $barang = Barang::find($request->barang_id)->nama_barang;

        if (str_contains(strtolower($barang), 'motor') || str_contains(strtolower($barang), 'mobil')) {
            $asset->no_rangka = $request->no_rangka;
            $asset->no_mesin = $request->no_mesin;
            $asset->no_polisi = $request->no_polisi;
            $asset->no_bpkb = $request->no_bpkb;
        } else {
            $asset->no_rangka = null;
            $asset->no_mesin = null;
            $asset->no_polisi = null;
            $asset->no_bpkb = null;
        }

        $asset->save();

        $asset->load('barang');
        // 🟦 LOG: Mengedit Asset
        activity()
            ->causedBy(Auth::user())
            ->performedOn($asset)
            ->withProperties([
                'nama_barang'  => $asset->barang->nama_barang ?? null,
                'register' => $asset->register,
                'merk' => $asset->merk,
                'model_type' => $asset->model_type
            ])
            ->log('Mengedit asset');

        return redirect()->route('asset.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Asset $asset)
    {
        $asset->load('barang');
        // 🟦 LOG: Menghapus Asset
        activity()
            ->causedBy(Auth::user())
            ->performedOn($asset)
            ->withProperties([
                'nama_barang'  => $asset->barang->nama_barang ?? null,
                'register' => $asset->register,
                'merk' => $asset->merk,
                'model_type' => $asset->model_type
            ])
            ->log('Menghapus asset');

        $asset->delete();

        return redirect()->route('asset.index')->with('success', 'Data asset berhasil dihapus.');
    }

    public function export()
    {
        return Excel::download(new AssetExport, 'data-asset.xlsx');
    }
}
