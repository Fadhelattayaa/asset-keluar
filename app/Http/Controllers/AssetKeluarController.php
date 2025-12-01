<?php

namespace App\Http\Controllers;

use App\Models\AssetKeluar;
use App\Models\Asset;
use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

// Log Activity
use function activity;

class AssetKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = AssetKeluar::with(['asset.barang', 'peminjam'])->oldest();

        if ($request->has('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('asset.barang', function ($q2) use ($search) {
                    $q2->where('nama_barang', 'like', '%' . $search . '%');
                })
                ->orWhereHas('peminjam', function ($q2) use ($search) {
                    $q2->where('nama', 'like', '%' . $search . '%');
                })
                ->orWhere('keterangan', 'like', '%' . $search . '%');
            });
        }

        $assetKeluars = $query->get();
        return view('asset_keluar.index', compact('assetKeluars'));
    }

    public function create()
    {
        $assets = Asset::with('barang')->where('kondisi', '!=', 'Rusak Berat')->get();
        $peminjams = Peminjam::all();
        return view('asset_keluar.create', compact('assets', 'peminjams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id' => 'nullable|exists:peminjams,id',
            'asset_id' => 'required|exists:assets,id',
            'titik_koordinat' => ['nullable', 'regex:/^-?\d{1,3}\.\d+,\s?-?\d{1,3}\.\d+$/'],
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'nullable|date',
            'keterangan' => 'required|in:dihibahkan,peminjaman,penempatan,dikembalikan',
            'catatan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ],[
            'asset_id.required' => 'Asset wajib dipilih.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'keterangan.required' => 'Keterangan wajib dipilih.',
        ]);

        $data = $request->only([
            'peminjam_id',
            'asset_id',
            'titik_koordinat',
            'tanggal_mulai',
            'tanggal_berakhir',
            'keterangan',
            'catatan',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('asset_keluar', 'public');
        }

        $assetKeluar = AssetKeluar::create($data);

        // Update status asset
        $asset = Asset::with('barang')->find($request->asset_id);
        if ($asset) {
            $asset->keterangan = $request->keterangan === 'dikembalikan'
                ? 'tersedia'
                : $request->keterangan;
            $asset->save();
        }

        // pastikan relasi ke-load
        $assetKeluar->load('asset.barang', 'peminjam');

        // === Tentukan label_pihak & nilai pihak ===
        $labelPihak = null;
        $pihak = null;

        if ($request->keterangan === 'penempatan') {
            $labelPihak = 'Penempatan';
            $pihak = $assetKeluar->titik_koordinat; // atau ganti jika nanti ada field lokasi khusus
        } elseif ($request->keterangan === 'dihibahkan') {
            $labelPihak = 'Penerima';
        } elseif ($request->keterangan === 'peminjaman') {
            $labelPihak = 'Peminjam';
        }

        // kalau ada peminjam, bedakan instansi/perorangan
        if ($assetKeluar->peminjam && $assetKeluar->peminjam->nama) {
            $nama = $assetKeluar->peminjam->nama;
            if ($assetKeluar->peminjam->jenis === 'instansi' && $assetKeluar->peminjam->instansi) {
                $pihak = $nama . ' (' . $assetKeluar->peminjam->instansi . ')';
            } else {
                $pihak = $nama;
            }
        }

        // 🟦 LOG: Tambah Asset Keluar
        activity()
            ->causedBy(Auth::user())
            ->performedOn($assetKeluar)
            ->withProperties([
                'register'       => $asset->register ?? null,
                'nama_barang'    => $asset->barang->nama_barang ?? null,
                'pihak'          => $pihak,
                'label_pihak'    => $labelPihak,
                'keterangan'     => $request->keterangan,
                'tanggal_mulai'  => $request->tanggal_mulai,
                'tanggal_akhir'  => $request->tanggal_berakhir,
                'titik_koordinat'=> $request->titik_koordinat,
            ])
            ->log('Menambahkan data asset keluar');

        return redirect()->route('asset_keluar.index')
            ->with('success', 'Data asset keluar berhasil ditambahkan.');
    }

    public function show($id)
    {
        $assetKeluar = AssetKeluar::with(['asset.barang', 'peminjam'])->findOrFail($id);
        return view('asset_keluar.show', compact('assetKeluar'));
    }

    public function edit(AssetKeluar $assetKeluar)
    {
        $assets = Asset::with('barang')->where('kondisi', '!=', 'Rusak Berat')->get();
        $peminjams = Peminjam::all();
        return view('asset_keluar.edit', compact('assetKeluar', 'assets', 'peminjams'));
    }

    public function update(Request $request, AssetKeluar $assetKeluar)
    {
        $user = Auth::user();

        /**
         * @var \App\Models\User|\Spatie\Permission\Traits\HasRoles $user
         */

        // =====================================================================
        // ROLE: PETUGAS LAPANGAN → Update titik + foto saja
        // =====================================================================
        if ($user && $user->hasRole('Petugas lapangan')) {

            $request->validate([
                'titik_koordinat' => 'nullable|string',
                'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $data = [
                'titik_koordinat' => $request->titik_koordinat,
            ];

            if ($request->hasFile('foto')) {
                if ($assetKeluar->foto && Storage::disk('public')->exists($assetKeluar->foto)) {
                    Storage::disk('public')->delete($assetKeluar->foto);
                }
                $data['foto'] = $request->file('foto')->store('asset_keluar', 'public');
            }

            $assetKeluar->update($data);

            $assetKeluar->load('asset.barang', 'peminjam');

            // tentukan pihak (untuk info titik koordinat, label tetap penempatan bila keterangan penempatan)
            $labelPihak = null;
            $pihak = null;
            if ($assetKeluar->keterangan === 'penempatan') {
                $labelPihak = 'Penempatan';
                $pihak = $assetKeluar->titik_koordinat;
            }

            if ($assetKeluar->peminjam && $assetKeluar->peminjam->nama) {
                $nama = $assetKeluar->peminjam->nama;
                if ($assetKeluar->peminjam->jenis === 'instansi' && $assetKeluar->peminjam->instansi) {
                    $pihak = $nama . ' (' . $assetKeluar->peminjam->instansi . ')';
                } else {
                    $pihak = $nama;
                }
            }

            // 🟦 LOG: Petugas update lokasi + foto
            activity()
                ->causedBy($user)
                ->performedOn($assetKeluar)
                ->withProperties([
                    'register'       => $assetKeluar->asset->register ?? null,
                    'nama_barang'    => $assetKeluar->asset->barang->nama_barang ?? null,
                    'pihak'          => $pihak,
                    'label_pihak'    => $labelPihak,
                    'titik_koordinat'=> $assetKeluar->titik_koordinat,
                ])
                ->log('Petugas memperbarui titik koordinat atau foto asset keluar');

            return redirect()->route('asset_keluar.index')
                ->with('success', 'Update petugas lapangan berhasil.');
        }

        // =====================================================================
        // ROLE: SUPERADMIN // ADMIN
        // =====================================================================
        $request->validate([
            'peminjam_id' => 'nullable|exists:peminjams,id',
            'asset_id' => 'required|exists:assets,id',
            'titik_koordinat' => ['nullable', 'regex:/^-?\d{1,3}\.\d+,\s?-?\d{1,3}\.\d+$/'],
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'nullable|date',
            'keterangan' => 'required|in:dihibahkan,peminjaman,penempatan,dikembalikan',
            'catatan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'peminjam_id',
            'asset_id',
            'titik_koordinat',
            'tanggal_mulai',
            'tanggal_berakhir',
            'keterangan',
            'catatan',
        ]);

        if ($request->hasFile('foto')) {
            if ($assetKeluar->foto && Storage::disk('public')->exists($assetKeluar->foto)) {
                Storage::disk('public')->delete($assetKeluar->foto);
            }
            $data['foto'] = $request->file('foto')->store('asset_keluar', 'public');
        }

        $assetKeluar->update($data);

        // Update status asset
        $asset = Asset::with('barang')->find($request->asset_id);
        if ($asset) {
            $asset->keterangan =
                $request->keterangan === 'dikembalikan'
                ? 'tersedia'
                : $request->keterangan;
            $asset->save();
        }

        $assetKeluar->load('asset.barang', 'peminjam');

        // tentukan label_pihak & pihak
        $labelPihak = null;
        $pihak = null;

        if ($request->keterangan === 'penempatan') {
            $labelPihak = 'Penempatan';
            $pihak = $assetKeluar->titik_koordinat;
        } elseif ($request->keterangan === 'dihibahkan') {
            $labelPihak = 'Penerima';
        } elseif ($request->keterangan === 'peminjaman') {
            $labelPihak = 'Peminjam';
        }

        if ($assetKeluar->peminjam && $assetKeluar->peminjam->nama) {
            $nama = $assetKeluar->peminjam->nama;
            if ($assetKeluar->peminjam->jenis === 'instansi' && $assetKeluar->peminjam->instansi) {
                $pihak = $nama . ' (' . $assetKeluar->peminjam->instansi . ')';
            } else {
                $pihak = $nama;
            }
        }

        // 🟦 LOG: Update asset keluar
        activity()
            ->causedBy($user)
            ->performedOn($assetKeluar)
            ->withProperties([
                'register'       => $asset->register ?? null,
                'nama_barang'    => $asset->barang->nama_barang ?? null,
                'pihak'          => $pihak,
                'label_pihak'    => $labelPihak,
                'keterangan'     => $request->keterangan,
                'tanggal_mulai'  => $request->tanggal_mulai,
                'tanggal_akhir'  => $request->tanggal_berakhir,
                'titik_koordinat'=> $request->titik_koordinat,
            ])
            ->log('Memperbarui data asset keluar');

        return redirect()->route('asset_keluar.index')
            ->with('success', 'Data asset keluar berhasil diperbarui.');
    }

    public function destroy(AssetKeluar $assetKeluar)
    {
        if ($assetKeluar->foto && Storage::disk('public')->exists($assetKeluar->foto)) {
            Storage::disk('public')->delete($assetKeluar->foto);
        }

        $assetKeluar->load('asset.barang', 'peminjam');
        $asset = $assetKeluar->asset;

        // siapkan pihak + label
        $labelPihak = null;
        $pihak = null;

        if ($assetKeluar->keterangan === 'penempatan') {
            $labelPihak = 'Penempatan';
            $pihak = $assetKeluar->titik_koordinat;
        } elseif ($assetKeluar->keterangan === 'dihibahkan') {
            $labelPihak = 'Penerima';
        } elseif ($assetKeluar->keterangan === 'peminjaman') {
            $labelPihak = 'Peminjam';
        }

        if ($assetKeluar->peminjam && $assetKeluar->peminjam->nama) {
            $nama = $assetKeluar->peminjam->nama;
            if ($assetKeluar->peminjam->jenis === 'instansi' && $assetKeluar->peminjam->instansi) {
                $pihak = $nama . ' (' . $assetKeluar->peminjam->instansi . ')';
            } else {
                $pihak = $nama;
            }
        }

        // 🟦 LOG: Hapus Asset Keluar
        activity()
            ->causedBy(Auth::user())
            ->performedOn($assetKeluar)
            ->withProperties([
                'register'    => $asset?->register,
                'nama_barang' => $asset?->barang->nama_barang ?? null,
                'pihak'       => $pihak,
                'label_pihak' => $labelPihak,
            ])
            ->log('Menghapus data asset keluar');

        $assetKeluar->delete();

        if ($asset) {
            $asset->keterangan = 'tersedia';
            $asset->save();
        }

        return redirect()->route('asset_keluar.index')
            ->with('success', 'Data asset keluar berhasil dihapus dan status asset diubah menjadi tersedia');
    }
}
