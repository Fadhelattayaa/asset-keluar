<?php

namespace App\Http\Controllers;

use App\Models\AsetElektronik;
use App\Models\AsalPerolehan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use function activity;

class AsetElektronikController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $search = $request->search;

        $asetElektroniks = AsetElektronik::with('asalPerolehan')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_aset', 'like', "%{$search}%")
                      ->orWhere('nama_elektronik', 'like', "%{$search}%")
                      ->orWhere('merek', 'like', "%{$search}%")
                      ->orWhere('nomor_seri', 'like', "%{$search}%")
                      ->orWhereHas('asalPerolehan', function ($q2) use ($search) {
                          $q2->where('nama_asal_perolehan', 'like', "%{$search}%");
                      });
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('aset_elektronik.index', compact('asetElektroniks', 'search'));
    }

    // ================= CREATE =================
   
    public function create()
    {
        // Generate Kode Aset
        $last = AsetElektronik::latest('id')->first();

        if ($last) {
            $urut = (int) substr($last->kode_aset, -3) + 1;
        } else {
            $urut = 1;
        }

        $kodeAset = 'KD-ELK-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

        $asalPerolehans = AsalPerolehan::orderBy('nama_asal_perolehan')->get();

        return view('aset_elektronik.create', compact('asalPerolehans', 'kodeAset'));
    }

    // ================= STORE =================
        public function store(Request $request)
    {
        $request->validate(
            [
                'nama_elektronik'   => 'required|string',
                'merek'             => 'nullable|string',
                'nomor_seri'        => 'nullable|string',
                'asal_perolehan_id' => 'required|exists:asal_perolehans,id',
                'kondisi'           => 'required|in:Baik,Kurang baik,Rusak berat',
                'tanggal_perolehan' => 'nullable|date',
                'keterangan'        => 'nullable|string',
                'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'nama_elektronik.required'   => 'Nama elektronik wajib diisi',
                'asal_perolehan_id.required' => 'Asal perolehan wajib dipilih',
                'kondisi.required'           => 'Kondisi elektronik wajib dipilih',
            ]
        );

        // ================= Generate Kode Aset =================
        $last = AsetElektronik::latest('id')->first();

        if ($last) {
            $urut = (int) substr($last->kode_aset, -3) + 1;
        } else {
            $urut = 1;
        }

        $kodeAset = 'KD-ELK-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

        // ================= Simpan Data =================
        $data = $request->all();
        $data['kode_aset'] = $kodeAset;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aset-elektronik', 'public');
        }

        $asetElektronik = AsetElektronik::create($data);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($asetElektronik)
            ->withProperties([
                'kode_aset'       => $asetElektronik->kode_aset,
                'nama_elektronik' => $asetElektronik->nama_elektronik,
                'merek'           => $asetElektronik->merek,
                'nomor_seri'      => $asetElektronik->nomor_seri,
            ])
            ->log('Menambahkan aset elektronik');

        return redirect()
            ->route('aset_elektronik.index')
            ->with('success', 'Aset elektronik berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit(int $id)
    {
        $asetElektronik = AsetElektronik::findOrFail($id);
        $asalPerolehans = AsalPerolehan::orderBy('nama_asal_perolehan')->get();

        return view('aset_elektronik.edit', compact('asetElektronik', 'asalPerolehans'));
    }

    // ================= UPDATE =================
    public function update(Request $request, int $id)
    {
        $asetElektronik = AsetElektronik::findOrFail($id);

        $request->validate(
            [
                'nama_elektronik'   => 'required|string',
                'merek'             => 'nullable|string',
                'nomor_seri'        => 'nullable|string',
                'asal_perolehan_id' => 'required|exists:asal_perolehans,id',
                'kondisi'           => 'required|in:Baik,Kurang baik,Rusak berat',
                'tanggal_perolehan' => 'nullable|date',
                'keterangan'        => 'nullable|string',
                'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
        );

        $data = $request->all();

        // Jangan ubah kode aset
        unset($data['kode_aset']);

        if ($request->hasFile('foto')) {

            if (
                $asetElektronik->foto &&
                Storage::disk('public')->exists($asetElektronik->foto)
            ) {
                Storage::disk('public')->delete($asetElektronik->foto);
            }

            $data['foto'] = $request->file('foto')->store('aset-elektronik', 'public');
        }

        $asetElektronik->update($data);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($asetElektronik)
            ->withProperties([
                'kode_aset'       => $asetElektronik->kode_aset,
                'nama_elektronik' => $asetElektronik->nama_elektronik,
                'merek'           => $asetElektronik->merek,
                'nomor_seri'      => $asetElektronik->nomor_seri,
            ])
            ->log('Mengedit aset elektronik');

        return redirect()
            ->route('aset_elektronik.index')
            ->with('success', 'Aset elektronik berhasil diperbarui');
    }

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $asetElektronik = AsetElektronik::findOrFail($id);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($asetElektronik)
            ->withProperties([
                'kode_aset'       => $asetElektronik->kode_aset,
                'nama_elektronik' => $asetElektronik->nama_elektronik,
                'merek'           => $asetElektronik->merek,
                'nomor_seri'      => $asetElektronik->nomor_seri,
            ])
            ->log('Menghapus aset elektronik');

        if (
            $asetElektronik->foto &&
            Storage::disk('public')->exists($asetElektronik->foto)
        ) {
            Storage::disk('public')->delete($asetElektronik->foto);
        }

        $asetElektronik->delete();

        return redirect()
            ->route('aset_elektronik.index')
            ->with('success', 'Aset elektronik berhasil dihapus');
    }

    // ================= SHOW =================
    public function show(int $id)
    {
        $asetElektronik = AsetElektronik::with('asalPerolehan')->findOrFail($id);

        return view('aset_elektronik.show', compact('asetElektronik'));
    }
}