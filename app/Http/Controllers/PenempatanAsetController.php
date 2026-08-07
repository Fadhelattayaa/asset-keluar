<?php

namespace App\Http\Controllers;
use App\Models\PeminjamanAset;
use App\Models\PenempatanAset;
use App\Models\AsetKendaraan;
use App\Models\AsetElektronik;
use App\Models\AsetPerabotKantor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function activity;

class PenempatanAsetController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $search = $request->search;

        $penempatanAset = PenempatanAset::when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_penempatan', 'like', "%{$search}%")
                      ->orWhere('jenis_aset', 'like', "%{$search}%")
                      ->orWhere('kode_aset', 'like', "%{$search}%")
                      ->orWhere('nama_aset', 'like', "%{$search}%")
                      ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('penempatan_aset.index', compact('penempatanAset', 'search'));
    }

    // ================= CREATE =================
    public function create()
    {
        $aset = $this->getAllAset();

        $last = PenempatanAset::latest('id')->first();

        if ($last) {
            $nomor = (int) substr($last->no_penempatan, -3) + 1;
        } else {
            $nomor = 1;
        }

        $noPenempatan = 'PTM-AST-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);

        return view('penempatan_aset.create', compact('aset', 'noPenempatan'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'jenis_aset'         => 'required|string',
            'kode_aset'          => 'required|string',
            'lokasi'             => 'required|string',
            'tanggal_penempatan' => 'required|date',
        ], [
            'jenis_aset.required'         => 'Jenis aset wajib diisi.',
            'kode_aset.required'          => 'Kode aset wajib diisi.',
            'lokasi.required'             => 'Lokasi wajib diisi.',
            'tanggal_penempatan.required' => 'Tanggal penempatan wajib diisi.',
        ]);

        $last = PenempatanAset::latest('id')->first();

        if ($last) {
            $nomor = (int) substr($last->no_penempatan, -3) + 1;
        } else {
            $nomor = 1;
        }

        $noPenempatan = 'PTM-AST-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);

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

        $data = PenempatanAset::create([
            'no_penempatan'      => $noPenempatan,
            'jenis_aset'         => $request->jenis_aset,
            'kode_aset'          => $request->kode_aset,
            'nama_aset'          => $namaAset,
            'lokasi'             => $request->lokasi,
            'tanggal_penempatan' => $request->tanggal_penempatan,
        ]);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->withProperties([
                'no_penempatan' => $data->no_penempatan,
                'kode_aset'     => $data->kode_aset,
                'nama_aset'     => $data->nama_aset,
            ])
            ->log('Menambahkan data penempatan aset');

        return redirect()->route('penempatan_aset.index')
            ->with('success', 'Penempatan Aset berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit(int $id)
    {
        $data = PenempatanAset::findOrFail($id);
        $aset = $this->getAllAset();
                
        return view('penempatan_aset.edit', compact('data', 'aset'));
    }
                
    // ================= UPDATE =================
    public function update(Request $request, int $id)
    {
        $data = PenempatanAset::findOrFail($id);
                
        $request->validate([
            'jenis_aset'         => 'required|string',
            'kode_aset'          => 'required|string',
            'lokasi'             => 'required|string',
            'tanggal_penempatan' => 'required|date',
        ], [
            'jenis_aset.required'         => 'Jenis aset wajib diisi.',
            'kode_aset.required'          => 'Kode aset wajib diisi.',
            'lokasi.required'             => 'Lokasi wajib diisi.',
            'tanggal_penempatan.required' => 'Tanggal penempatan wajib diisi.',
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
            // no_penempatan tidak diubah
            'jenis_aset'         => $request->jenis_aset,
            'kode_aset'          => $request->kode_aset,
            'nama_aset'          => $namaAset,
            'lokasi'             => $request->lokasi,
            'tanggal_penempatan' => $request->tanggal_penempatan,
        ]);
            
        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->withProperties([
                'no_penempatan' => $data->no_penempatan,
                'kode_aset'     => $data->kode_aset,
                'nama_aset'     => $data->nama_aset,
            ])
            ->log('Mengedit data penempatan aset');
            
        return redirect()->route('penempatan_aset.index')
            ->with('success', 'Penempatan Aset berhasil diperbarui');
    }

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $data = PenempatanAset::findOrFail($id);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->log('Menghapus data penempatan aset');

        $data->delete();

        return redirect()->route('penempatan_aset.index')
            ->with('success', 'Penempatan Aset berhasil dihapus');
    }

    // ================= SHOW =================
    public function show(int $id)
    {
        $data = PenempatanAset::findOrFail($id);
        return view('penempatan_aset.show', compact('data'));
    }

    // ================= HELPER =================
    
    private function getAllAset()
    {
        $kodeDipinjam = PeminjamanAset::whereIn('status', ['Menunggu', 'Disetujui'])
            ->pluck('kode_aset');
                
        return [
            'kendaraan' => AsetKendaraan::select('kode_aset', 'nama_kendaraan as nama')
                ->whereNotIn('kode_aset', $kodeDipinjam)
                ->whereNotIn('kondisi', ['Rusak Berat', 'Kurang Baik'])
                ->get(),
                
            'elektronik' => AsetElektronik::select('kode_aset', 'nama_elektronik as nama')
                ->whereNotIn('kode_aset', $kodeDipinjam)
                ->whereNotIn('kondisi', ['Rusak Berat', 'Kurang Baik'])
                ->get(),
                
            'perabot_kantor' => AsetPerabotKantor::select('kode_aset', 'nama_perabot as nama')
                ->whereNotIn('kode_aset', $kodeDipinjam)
                ->whereNotIn('kondisi', ['Rusak Berat', 'Kurang Baik'])
                ->get(),
        ];
    }
}