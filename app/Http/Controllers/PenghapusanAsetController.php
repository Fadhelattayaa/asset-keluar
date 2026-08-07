<?php

namespace App\Http\Controllers;

use App\Models\PenghapusanAset;
use App\Models\AsetKendaraan;
use App\Models\AsetElektronik;
use App\Models\AsetPerabotKantor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function activity;

class PenghapusanAsetController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $search = $request->search;

        $penghapusanAset = PenghapusanAset::when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_penghapusan', 'like', "%{$search}%")
                      ->orWhere('jenis_aset', 'like', "%{$search}%")
                      ->orWhere('kode_aset', 'like', "%{$search}%")
                      ->orWhere('nama_aset', 'like', "%{$search}%")
                      ->orWhere('metode_penghapusan', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('penghapusan_aset.index', compact('penghapusanAset', 'search'));
    }

    // ================= CREATE =================
    public function create()
    {
        $aset = $this->getAllAset();

        $last = PenghapusanAset::latest('id')->first();

        if ($last) {
            $lastNumber = (int) substr($last->no_penghapusan, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $noPenghapusan = 'PGH-AST-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('penghapusan_aset.create', compact('aset', 'noPenghapusan'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'jenis_aset'           => 'required|string',
            'kode_aset'            => 'required|string',
            'tanggal_penghapusan'  => 'required|date',
            'metode_penghapusan'   => 'required|string',
            'alasan_penghapusan'   => 'nullable|string',
        ], [
            'jenis_aset.required'            => 'Jenis aset wajib diisi.',
            'kode_aset.required'             => 'Kode aset wajib diisi.',
            'tanggal_penghapusan.required'   => 'Tanggal penghapusan wajib diisi.',
            'metode_penghapusan.required'    => 'Metode penghapusan wajib diisi.',
        ]);

        // Generate No Penghapusan Otomatis
        $last = PenghapusanAset::latest('id')->first();

        if ($last) {
            $lastNumber = (int) substr($last->no_penghapusan, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $noPenghapusan = 'PGH-AST-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Ambil Nama Aset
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

        $data = PenghapusanAset::create([
            'no_penghapusan'       => $noPenghapusan,
            'jenis_aset'           => $request->jenis_aset,
            'kode_aset'            => $request->kode_aset,
            'nama_aset'            => $namaAset,
            'tanggal_penghapusan'  => $request->tanggal_penghapusan,
            'metode_penghapusan'   => $request->metode_penghapusan,
            'alasan_penghapusan'   => $request->alasan_penghapusan,
        ]);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->withProperties([
                'no_penghapusan' => $data->no_penghapusan,
                'kode_aset'      => $data->kode_aset,
                'nama_aset'      => $data->nama_aset,
            ])
            ->log('Menambahkan data penghapusan aset');

        return redirect()
            ->route('penghapusan_aset.index')
            ->with('success', 'Penghapusan Aset berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit(int $id)
    {
        $data = PenghapusanAset::findOrFail($id);
        $aset = $this->getAllAset();
                
        return view('penghapusan_aset.edit', compact('data', 'aset'));
    }
                
    // ================= UPDATE =================
    public function update(Request $request, int $id)
    {
        $data = PenghapusanAset::findOrFail($id);
                
        $request->validate([
            'jenis_aset'           => 'required|string',
            'kode_aset'            => 'required|string',
            'tanggal_penghapusan'  => 'required|date',
            'metode_penghapusan'   => 'required|string',
            'alasan_penghapusan'   => 'nullable|string',
        ], [
            'jenis_aset.required'           => 'Jenis aset wajib diisi.',
            'kode_aset.required'            => 'Kode aset wajib diisi.',
            'tanggal_penghapusan.required'  => 'Tanggal penghapusan wajib diisi.',
            'metode_penghapusan.required'   => 'Metode penghapusan wajib diisi.',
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
            'no_penghapusan'       => $data->no_penghapusan,
            'jenis_aset'           => $request->jenis_aset,
            'kode_aset'            => $request->kode_aset,
            'nama_aset'            => $namaAset,
            'tanggal_penghapusan'  => $request->tanggal_penghapusan,
            'metode_penghapusan'   => $request->metode_penghapusan,
            'alasan_penghapusan'   => $request->alasan_penghapusan,
        ]);
            
        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->withProperties([
                'no_penghapusan' => $data->no_penghapusan,
                'kode_aset'      => $data->kode_aset,
                'nama_aset'      => $data->nama_aset,
            ])
            ->log('Mengedit data penghapusan aset');
            
        return redirect()
            ->route('penghapusan_aset.index')
            ->with('success', 'Penghapusan Aset berhasil diperbarui');
    }

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $data = PenghapusanAset::findOrFail($id);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($data)
            ->log('Menghapus data penghapusan aset');

        $data->delete();

        return redirect()->route('penghapusan_aset.index')
            ->with('success', 'Penghapusan Aset berhasil dihapus');
    }

    // ================= SHOW =================
    public function show(int $id)
    {
        $data = PenghapusanAset::findOrFail($id);
        return view('penghapusan_aset.show', compact('data'));
    }

    // ================= HELPER =================
        private function getAllAset()
    {
        return [
            'kendaraan' => AsetKendaraan::where('kondisi', 'Rusak Berat')
                ->select('kode_aset', 'nama_kendaraan as nama')
                ->get(),

            'elektronik' => AsetElektronik::where('kondisi', 'Rusak Berat')
                ->select('kode_aset', 'nama_elektronik as nama')
                ->get(),

            'perabot_kantor' => AsetPerabotKantor::where('kondisi', 'Rusak Berat')
                ->select('kode_aset', 'nama_perabot as nama')
                ->get(),
        ];
    }
}