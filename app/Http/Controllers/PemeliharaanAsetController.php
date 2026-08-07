<?php

namespace App\Http\Controllers;

use App\Models\PemeliharaanAset;
use App\Models\AsetKendaraan;
use App\Models\AsetElektronik;
use App\Models\AsetPerabotKantor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function activity;

class PemeliharaanAsetController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $search = $request->search;

        $pemeliharaanAset = PemeliharaanAset::when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_pemeliharaan', 'like', "%{$search}%")
                      ->orWhere('jenis_aset', 'like', "%{$search}%")
                      ->orWhere('kode_aset', 'like', "%{$search}%")
                      ->orWhere('nama_aset', 'like', "%{$search}%")
                      ->orWhere('jenis_pemeliharaan', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('pemeliharaan_aset.index', compact('pemeliharaanAset', 'search'));
    }

    // ================= CREATE =================
    public function create()
    {
        $aset = $this->getAllAset();

        $last = PemeliharaanAset::latest('id')->first();

        if ($last) {
            $lastNumber = (int) substr($last->no_pemeliharaan, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $noPemeliharaan = 'PMH-AST-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('pemeliharaan_aset.create', compact('aset', 'noPemeliharaan'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'jenis_aset'           => 'required|string',
            'kode_aset'            => 'required|string',
            'tanggal_pemeliharaan' => 'required|date',
            'jenis_pemeliharaan'   => 'required|string',
            'biaya'                => 'required|integer',
        ],[
            'jenis_aset.required'           => 'Jenis aset wajib diisi.',
            'kode_aset.required'            => 'Kode aset wajib diisi.',
            'tanggal_pemeliharaan.required' => 'Tanggal pemeliharaan wajib diisi.',
            'jenis_pemeliharaan.required'   => 'Jenis pemeliharaan wajib diisi.',
            'biaya.required'                => 'Biaya wajib diisi.',
        ]);

        // Generate No Pemeliharaan
        $last = PemeliharaanAset::latest('id')->first();

        if ($last) {
            $lastNumber = (int) substr($last->no_pemeliharaan, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $noPemeliharaan = 'PMH-AST-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $namaAset = '';

        switch ($request->jenis_aset) {

            case 'kendaraan':
                $aset = AsetKendaraan::where('kode_aset', $request->kode_aset)->first();
                $namaAset = $aset->nama_kendaraan ?? '';
                break;

            case 'elektronik':
                $aset = AsetElektronik::where('kode_aset', $request->kode_aset)->first();
                $namaAset = $aset->nama_elektronik ?? '';
                break;

            case 'perabot_kantor':
                $aset = AsetPerabotKantor::where('kode_aset', $request->kode_aset)->first();
                $namaAset = $aset->nama_perabot ?? '';
                break;
        }

        $data = PemeliharaanAset::create([
            'no_pemeliharaan'      => $noPemeliharaan,
            'jenis_aset'           => $request->jenis_aset,
            'kode_aset'            => $request->kode_aset,
            'nama_aset'            => $namaAset,
            'tanggal_pemeliharaan' => $request->tanggal_pemeliharaan,
            'jenis_pemeliharaan'   => $request->jenis_pemeliharaan,
            'biaya'                => $request->biaya,
        ]);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->withProperties([
                'no_pemeliharaan' => $data->no_pemeliharaan,
                'kode_aset'       => $data->kode_aset,
                'nama_aset'       => $data->nama_aset,
            ])
            ->log('Menambahkan data pemeliharaan aset');

        return redirect()->route('pemeliharaan_aset.index')
            ->with('success', 'Pemeliharaan Aset berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit(int $id)
    {
        $data = PemeliharaanAset::findOrFail($id);
        $aset = $this->getAllAset();

        return view('pemeliharaan_aset.edit', compact('data', 'aset'));
    }

    // ================= UPDATE =================
    public function update(Request $request, int $id)
    {
        $data = PemeliharaanAset::findOrFail($id);

        $request->validate([
            'jenis_aset'           => 'required|string',
            'kode_aset'            => 'required|string',
            'tanggal_pemeliharaan' => 'required|date',
            'jenis_pemeliharaan'   => 'required|string',
            'biaya'                => 'required|integer',
        ]);

        $namaAset = '';

        switch ($request->jenis_aset) {

            case 'kendaraan':
                $aset = AsetKendaraan::where('kode_aset', $request->kode_aset)->first();
                $namaAset = $aset->nama_kendaraan ?? '';
                break;

            case 'elektronik':
                $aset = AsetElektronik::where('kode_aset', $request->kode_aset)->first();
                $namaAset = $aset->nama_elektronik ?? '';
                break;

            case 'perabot_kantor':
                $aset = AsetPerabotKantor::where('kode_aset', $request->kode_aset)->first();
                $namaAset = $aset->nama_perabot ?? '';
                break;
        }

        $data->update([
            'jenis_aset'           => $request->jenis_aset,
            'kode_aset'            => $request->kode_aset,
            'nama_aset'            => $namaAset,
            'tanggal_pemeliharaan' => $request->tanggal_pemeliharaan,
            'jenis_pemeliharaan'   => $request->jenis_pemeliharaan,
            'biaya'                => $request->biaya,
        ]);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->log('Mengedit data pemeliharaan aset');

        return redirect()->route('pemeliharaan_aset.index')
            ->with('success', 'Pemeliharaan Aset berhasil diperbarui');
    }

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $data = PemeliharaanAset::findOrFail($id);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->log('Menghapus data pemeliharaan aset');

        $data->delete();

        return redirect()->route('pemeliharaan_aset.index')
            ->with('success', 'Pemeliharaan Aset berhasil dihapus');
    }

    // ================= SHOW =================
    public function show(int $id)
    {
        $data = PemeliharaanAset::findOrFail($id);
        return view('pemeliharaan_aset.show', compact('data'));
    }

    // ================= HELPER =================
    private function getAllAset()
    {
        return [
            'kendaraan' => AsetKendaraan::where('kondisi', 'Kurang Baik')
                ->select('kode_aset', 'nama_kendaraan as nama')
                ->get(),

            'elektronik' => AsetElektronik::where('kondisi', 'Kurang Baik')
                ->select('kode_aset', 'nama_elektronik as nama')
                ->get(),

            'perabot_kantor' => AsetPerabotKantor::where('kondisi', 'Kurang Baik')
                ->select('kode_aset', 'nama_perabot as nama')
                ->get(),
        ];
    }
}