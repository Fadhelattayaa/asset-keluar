<?php

namespace App\Http\Controllers;

use App\Models\AsetKendaraan;
use App\Models\AsalPerolehan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use function activity;

class AsetKendaraanController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $search = $request->search;

        $asetKendaraans = AsetKendaraan::with('asalPerolehan')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_aset', 'like', "%{$search}%")
                      ->orWhere('nama_kendaraan', 'like', "%{$search}%")
                      ->orWhere('merek', 'like', "%{$search}%")
                      ->orWhere('nomor_polisi', 'like', "%{$search}%")
                      ->orWhereHas('asalPerolehan', function ($q2) use ($search) {
                          $q2->where('nama_asal_perolehan', 'like', "%{$search}%");
                      });
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('aset_kendaraan.index', compact('asetKendaraans', 'search'));
    }

    // ================= CREATE =================
    public function create()
    {
        // Generate Kode Aset
        $last = AsetKendaraan::latest('id')->first();
    
        if ($last) {
            $urut = (int) substr($last->kode_aset, -3) + 1;
        } else {
            $urut = 1;
        }
    
        $kodeAset = 'KD-KDR-' . str_pad($urut, 3, '0', STR_PAD_LEFT);
    
        $asalPerolehans = AsalPerolehan::orderBy('nama_asal_perolehan')->get();
    
        return view('aset_kendaraan.create', compact('asalPerolehans', 'kodeAset'));
    }
    
    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate(
            [
                'nama_kendaraan'    => 'required|string',
                'jenis_kendaraan'   => 'required|in:Motor,Mobil',
                'merek'             => 'nullable|string',
                'asal_perolehan_id' => 'required|exists:asal_perolehans,id',
                'kondisi'           => 'required|in:Baik,Kurang baik,Rusak berat',
                'tanggal_perolehan' => 'nullable|date',
                'nomor_polisi'      => 'required|string',
                'nomor_rangka'      => 'nullable|string',
                'nomor_mesin'       => 'nullable|string',
                'nomor_bpkb'        => 'nullable|string',
                'keterangan'        => 'nullable|string',
                'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'nama_kendaraan.required'    => 'Nama kendaraan wajib diisi',
                'jenis_kendaraan.required'   => 'Jenis kendaraan wajib dipilih',
                'asal_perolehan_id.required' => 'Asal perolehan wajib dipilih',
                'kondisi.required'           => 'Kondisi kendaraan wajib dipilih',
                'nomor_polisi.required'      => 'Nomor polisi wajib diisi',
            ]
        );
    
        // ================= Generate Kode Aset =================
        $last = AsetKendaraan::latest('id')->first();
    
        if ($last) {
            $urut = (int) substr($last->kode_aset, -3) + 1;
        } else {
            $urut = 1;
        }
    
        $kodeAset = 'KD-KDR-' . str_pad($urut, 3, '0', STR_PAD_LEFT);
    
        // ================= Simpan =================
        $data = $request->all();
        $data['kode_aset'] = $kodeAset;
    
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aset-kendaraan', 'public');
        }
    
        $asetKendaraan = AsetKendaraan::create($data);
    
        activity()
            ->causedBy(Auth::user())
            ->performedOn($asetKendaraan)
            ->withProperties([
                'kode_aset'      => $asetKendaraan->kode_aset,
                'nama_kendaraan' => $asetKendaraan->nama_kendaraan,
                'jenis'          => $asetKendaraan->jenis_kendaraan,
            ])
            ->log('Menambahkan data aset kendaraan');
    
        return redirect()
            ->route('aset_kendaraan.index')
            ->with('success', 'Aset kendaraan berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit(int $id)
    {
        $asetKendaraan = AsetKendaraan::findOrFail($id);
        $asalPerolehans = AsalPerolehan::orderBy('nama_asal_perolehan')->get();

        return view('aset_kendaraan.edit', compact('asetKendaraan', 'asalPerolehans'));
    }

    // ================= UPDATE =================
    public function update(Request $request, int $id)
    {
        $asetKendaraan = AsetKendaraan::findOrFail($id);

        $request->validate(
            [
                'nama_kendaraan'    => 'required|string',
                'jenis_kendaraan'   => 'required|in:Motor,Mobil',
                'merek'             => 'nullable|string',
                'asal_perolehan_id' => 'required|exists:asal_perolehans,id',
                'kondisi'           => 'required|in:Baik,Kurang baik,Rusak berat',
                'tanggal_perolehan' => 'nullable|date',
                'nomor_polisi'      => 'required|string',
                'nomor_rangka'      => 'nullable|string',
                'nomor_mesin'       => 'nullable|string',
                'nomor_bpkb'        => 'nullable|string',
                'keterangan'        => 'nullable|string',
                'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
        );

        $data = $request->all();

        // Jangan izinkan kode aset diubah
        unset($data['kode_aset']);

        if ($request->hasFile('foto')) {

            if (
                $asetKendaraan->foto &&
                Storage::disk('public')->exists($asetKendaraan->foto)
            ) {
                Storage::disk('public')->delete($asetKendaraan->foto);
            }

            $data['foto'] = $request->file('foto')->store('aset-kendaraan', 'public');
        }

        $asetKendaraan->update($data);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($asetKendaraan)
            ->withProperties([
                'kode_aset'      => $asetKendaraan->kode_aset,
                'nama_kendaraan' => $asetKendaraan->nama_kendaraan,
                'jenis'          => $asetKendaraan->jenis_kendaraan,
            ])
            ->log('Mengedit data aset kendaraan');

        return redirect()
            ->route('aset_kendaraan.index')
            ->with('success', 'Aset kendaraan berhasil diperbarui');
    }

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $asetKendaraan = AsetKendaraan::findOrFail($id);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($asetKendaraan)
            ->log('Menghapus data aset kendaraan');

        $asetKendaraan->delete();

        return redirect()
            ->route('aset_kendaraan.index')
            ->with('success', 'Aset kendaraan berhasil dihapus');
    }

    // ================= SHOW =================
    public function show(int $id)
    {
        $asetKendaraan = AsetKendaraan::with('asalPerolehan')->findOrFail($id);

        return view('aset_kendaraan.show', compact('asetKendaraan'));
    }
}