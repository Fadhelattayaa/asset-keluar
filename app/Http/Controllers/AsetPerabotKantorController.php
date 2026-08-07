<?php

namespace App\Http\Controllers;

use App\Models\AsetPerabotKantor;
use App\Models\AsalPerolehan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use function activity;

class AsetPerabotKantorController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $search = $request->search;

        $asetPerabotKantors = AsetPerabotKantor::with('asalPerolehan')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_aset', 'like', "%{$search}%")
                      ->orWhere('nama_perabot', 'like', "%{$search}%")
                      ->orWhere('jenis_perabot', 'like', "%{$search}%")
                      ->orWhere('merek', 'like', "%{$search}%")
                      ->orWhereHas('asalPerolehan', function ($q2) use ($search) {
                          $q2->where('nama_asal_perolehan', 'like', "%{$search}%");
                      });
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('aset_perabot_kantor.index', compact('asetPerabotKantors', 'search'));
    }

    // ================= CREATE =================
    public function create()
    {
        // Generate Kode Aset
        $last = AsetPerabotKantor::latest('id')->first();

        if ($last) {
            $urut = (int) substr($last->kode_aset, -3) + 1;
        } else {
            $urut = 1;
        }

        $kodeAset = 'KD-PRB-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

        $asalPerolehans = AsalPerolehan::orderBy('nama_asal_perolehan')->get();

        return view('aset_perabot_kantor.create', compact('asalPerolehans', 'kodeAset'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate(
            [
                'nama_perabot'      => 'required|string',
                'jenis_perabot'     => 'nullable|string',
                'merek'             => 'nullable|string',
                'bahan'             => 'nullable|string',
                'jumlah'            => 'required|integer|min:1',
                'asal_perolehan_id' => 'required|exists:asal_perolehans,id',
                'kondisi'           => 'required|in:Baik,Kurang baik,Rusak berat',
                'tanggal_perolehan' => 'nullable|date',
                'keterangan'        => 'nullable|string',
                'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
            [
                'nama_perabot.required'      => 'Nama perabot wajib diisi',
                'asal_perolehan_id.required' => 'Asal perolehan wajib dipilih',
                'kondisi.required'           => 'Kondisi perabot wajib dipilih',
                'jumlah.required'            => 'Jumlah wajib diisi',
                'jumlah.integer'             => 'Jumlah harus berupa angka',
                'jumlah.min'                 => 'Jumlah minimal 1',
            ]
        );

        // ================= Generate Kode Aset =================
        $last = AsetPerabotKantor::latest('id')->first();

        if ($last) {
            $urut = (int) substr($last->kode_aset, -3) + 1;
        } else {
            $urut = 1;
        }

        $kodeAset = 'KD-PRB-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

        // ================= Simpan =================
        $data = $request->all();
        $data['kode_aset'] = $kodeAset;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('aset-perabot-kantor', 'public');
        }

        $asetPerabotKantor = AsetPerabotKantor::create($data);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($asetPerabotKantor)
            ->withProperties([
                'kode_aset'     => $asetPerabotKantor->kode_aset,
                'nama_perabot'  => $asetPerabotKantor->nama_perabot,
                'jenis_perabot' => $asetPerabotKantor->jenis_perabot,
            ])
            ->log('Menambahkan data aset perabot kantor');

        return redirect()
            ->route('aset_perabot_kantor.index')
            ->with('success', 'Aset Perabot Kantor berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit(int $id)
    {
        $asetPerabotKantor = AsetPerabotKantor::findOrFail($id);
        $asalPerolehans = AsalPerolehan::orderBy('nama_asal_perolehan')->get();

        return view('aset_perabot_kantor.edit', compact('asetPerabotKantor', 'asalPerolehans'));
    }

    // ================= UPDATE =================
    public function update(Request $request, int $id)
    {
        $asetPerabotKantor = AsetPerabotKantor::findOrFail($id);

        $request->validate(
            [
                'nama_perabot'      => 'required|string',
                'jenis_perabot'     => 'nullable|string',
                'merek'             => 'nullable|string',
                'bahan'             => 'nullable|string',
                'jumlah'            => 'required|integer|min:1',
                'asal_perolehan_id' => 'required|exists:asal_perolehans,id',
                'kondisi'           => 'required|in:Baik,Kurang baik,Rusak berat',
                'tanggal_perolehan' => 'nullable|date',
                'keterangan'        => 'nullable|string',
                'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ],
        );

        $data = $request->all();

        // Jangan izinkan kode aset diubah
        unset($data['kode_aset']);

        if ($request->hasFile('foto')) {

            if (
                $asetPerabotKantor->foto &&
                Storage::disk('public')->exists($asetPerabotKantor->foto)
            ) {
                Storage::disk('public')->delete($asetPerabotKantor->foto);
            }

            $data['foto'] = $request->file('foto')->store('aset-perabot-kantor', 'public');
        }

        $asetPerabotKantor->update($data);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($asetPerabotKantor)
            ->withProperties([
                'kode_aset'     => $asetPerabotKantor->kode_aset,
                'nama_perabot'  => $asetPerabotKantor->nama_perabot,
                'jenis_perabot' => $asetPerabotKantor->jenis_perabot,
            ])
            ->log('Mengedit data aset perabot kantor');

        return redirect()
            ->route('aset_perabot_kantor.index')
            ->with('success', 'Aset Perabot Kantor berhasil diperbarui');
    }

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $asetPerabotKantor = AsetPerabotKantor::findOrFail($id);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($asetPerabotKantor)
            ->log('Menghapus data aset perabot kantor');

        if (
            $asetPerabotKantor->foto &&
            Storage::disk('public')->exists($asetPerabotKantor->foto)
        ) {
            Storage::disk('public')->delete($asetPerabotKantor->foto);
        }

        $asetPerabotKantor->delete();

        return redirect()
            ->route('aset_perabot_kantor.index')
            ->with('success', 'Aset Perabot Kantor berhasil dihapus');
    }

    // ================= SHOW =================
    public function show(int $id)
    {
        $asetPerabotKantor = AsetPerabotKantor::with('asalPerolehan')->findOrFail($id);

        return view('aset_perabot_kantor.show', compact('asetPerabotKantor'));
    }
}