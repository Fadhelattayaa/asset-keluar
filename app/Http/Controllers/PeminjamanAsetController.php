<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanAset;
use App\Models\AsetKendaraan;
use App\Models\AsetElektronik;
use App\Models\AsetPerabotKantor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function activity;

class PeminjamanAsetController extends Controller
{
    // ================= INDEX =================
public function index(Request $request)
{
    $search = $request->search;

    $query = PeminjamanAset::with('user');

    // Jika bukan admin, hanya tampilkan data milik user yang login
        /** @var \App\Models\User $user */
    $user = Auth::user();
    
    if ($user && !$user->hasRole('Admin')) {
        $query->where('user_id', $user->id);
    }

    $peminjamanAset = $query
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('no_peminjaman', 'like', "%{$search}%")
                    ->orWhere('jenis_aset', 'like', "%{$search}%")
                    ->orWhere('kode_aset', 'like', "%{$search}%")
                    ->orWhere('nama_aset', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q2) use ($search) {
                        $q2->where('nama_depan', 'like', "%{$search}%")
                            ->orWhere('nama_belakang', 'like', "%{$search}%");
                    });
            });
        })
        ->orderBy('id', 'asc')
        ->paginate(10);

    return view('peminjaman_aset.index', compact('peminjamanAset', 'search'));
}

    // ================= CREATE =================
    public function create()
    {
        $aset = $this->getAllAset();

        $last = PeminjamanAset::latest('id')->first();

        if ($last) {
            $lastNumber = (int) substr($last->no_peminjaman, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $noPeminjaman = 'PMJ-AST-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('peminjaman_aset.create', compact('aset', 'noPeminjaman'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'jenis_aset'      => 'required|string',
            'kode_aset'       => 'required|string',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date',
        ]);

        // cek aset sedang dipinjam
        $cekAset = PeminjamanAset::where('kode_aset', $request->kode_aset)
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->exists();
        if ($cekAset) {
            return back()
                ->withInput()
                ->withErrors([
                    'kode_aset' => 'Aset sedang dipinjam atau menunggu persetujuan.'
                ]);
        }
        
        $last = PeminjamanAset::latest('id')->first();

        if ($last) {
            $lastNumber = (int) substr($last->no_peminjaman, -3);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $noPeminjaman = 'PMJ-AST-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $namaAset = '';

switch ($request->jenis_aset) {
    case 'kendaraan':
        $namaAset = AsetKendaraan::where('kode_aset', $request->kode_aset)
                    ->value('nama_kendaraan');
        break;

    case 'elektronik':
        $namaAset = AsetElektronik::where('kode_aset', $request->kode_aset)
                    ->value('nama_elektronik');
        break;

    case 'perabot_kantor':
        $namaAset = AsetPerabotKantor::where('kode_aset', $request->kode_aset)
                    ->value('nama_perabot');
        break;
}

        $peminjamanAset = PeminjamanAset::create([
            'user_id'         => Auth::id(),
            'no_peminjaman'   => $noPeminjaman,
            'jenis_aset'      => $request->jenis_aset,
            'kode_aset'       => $request->kode_aset,
            'nama_aset' => $namaAset,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'Menunggu',
        ]);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($peminjamanAset)
            ->withProperties([
                'no_peminjaman' => $peminjamanAset->no_peminjaman,
                'kode_aset'     => $peminjamanAset->kode_aset,
                'nama_aset'     => $peminjamanAset->nama_aset,
            ])
            ->log('Menambahkan data peminjaman aset');

        return redirect()
            ->route('peminjaman_aset.index')
            ->with('success', 'Peminjaman Aset berhasil ditambahkan');
    }

    // ================= EDIT =================
public function edit(int $id)
{
    $data = PeminjamanAset::findOrFail($id);

    // Disetujui dan Selesai tidak boleh diedit
    if (in_array($data->status, ['Disetujui', 'Selesai'])) {
        return redirect()
            ->route('peminjaman_aset.index')
            ->with('error', 'Data tidak dapat diubah.');
    }

    $aset = $this->getAllAset($data->kode_aset);

    return view(
        'peminjaman_aset.edit',
        compact('data', 'aset')
    );
}

    // ================= UPDATE =================
public function update(Request $request, int $id)
{
    $peminjamanAset = PeminjamanAset::findOrFail($id);

    // Disetujui dan Selesai tidak boleh diedit
    if (in_array($peminjamanAset->status, ['Disetujui', 'Selesai'])) {
        return redirect()
            ->route('peminjaman_aset.index')
            ->with('error', 'Data tidak dapat diubah.');
    }

    $request->validate([
        'jenis_aset'      => 'required|string',
        'kode_aset'       => 'required|string',
        'tanggal_pinjam'  => 'required|date',
        'tanggal_kembali' => 'nullable|date',
    ]);

    $cekAset = PeminjamanAset::where('kode_aset', $request->kode_aset)
        ->where('id', '!=', $peminjamanAset->id)
        ->whereIn('status', ['Menunggu', 'Disetujui'])
        ->exists();

        if ($cekAset) {
            return back()
                ->withInput()
                ->withErrors([
                    'kode_aset' => 'Aset sedang dipinjam atau menunggu persetujuan.'
                ]);
        }

    $namaAset = '';

switch ($request->jenis_aset) {
    case 'kendaraan':
        $namaAset = AsetKendaraan::where('kode_aset', $request->kode_aset)
            ->value('nama_kendaraan');
        break;

    case 'elektronik':
        $namaAset = AsetElektronik::where('kode_aset', $request->kode_aset)
            ->value('nama_elektronik');
        break;

    case 'perabot_kantor':
        $namaAset = AsetPerabotKantor::where('kode_aset', $request->kode_aset)
            ->value('nama_perabot');
        break;
}

    $peminjamanAset->update([
        'jenis_aset'      => $request->jenis_aset,
        'kode_aset'       => $request->kode_aset,
        'nama_aset' => $namaAset,
        'tanggal_pinjam'  => $request->tanggal_pinjam,
        'tanggal_kembali' => $request->tanggal_kembali,

        // jika data ditolak lalu diperbaiki,
        // status kembali menunggu persetujuan admin
        'status'          => 'Menunggu',
    ]);

    activity()
        ->causedBy(Auth::user())
        ->performedOn($peminjamanAset)
        ->withProperties([
            'no_peminjaman' => $peminjamanAset->no_peminjaman,
            'kode_aset'     => $peminjamanAset->kode_aset,
            'nama_aset'     => $peminjamanAset->nama_aset,
        ])
        ->log('Mengedit data peminjaman aset');

    return redirect()
        ->route('peminjaman_aset.index')
        ->with('success', 'Peminjaman Aset berhasil diperbarui');
}

    // ================= APPROVE =================
    public function approve(int $id)
    {
        $data = PeminjamanAset::findOrFail($id);

        $data->update([
            'status' => 'Disetujui'
        ]);

        return back()->with(
            'success',
            'Peminjaman aset berhasil disetujui'
        );
    }

    // ================= REJECT =================
    public function reject(int $id)
    {
        $data = PeminjamanAset::findOrFail($id);

        $data->update([
            'status' => 'Ditolak'
        ]);

        return back()->with(
            'success',
            'Peminjaman aset berhasil ditolak'
        );
    }

    // ================= SELESAI =================
    public function selesai(int $id)
    {
        $data = PeminjamanAset::findOrFail($id);

        $data->update([
            'status' => 'Selesai'
        ]);

        return back()->with(
            'success',
            'Peminjaman aset telah selesai'
        );
    }

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $peminjamanAset = PeminjamanAset::findOrFail($id);

        activity()
            ->causedBy(Auth::user())
            ->performedOn($peminjamanAset)
            ->log('Menghapus data peminjaman aset');

        $peminjamanAset->delete();

        return redirect()
            ->route('peminjaman_aset.index')
            ->with('success', 'Peminjaman Aset berhasil dihapus');
    }

    // ================= SHOW =================
    public function show(int $id)
    {
        $peminjamanAset = PeminjamanAset::with('user')
            ->findOrFail($id);

        return view(
            'peminjaman_aset.show',
            compact('peminjamanAset')
        );
    }

    // ================= HELPER =================
    private function getAllAset($currentKode = null)
{
    $dipinjam = PeminjamanAset::whereIn('status', ['Menunggu', 'Disetujui'])
        ->when($currentKode, function ($query) use ($currentKode) {
            $query->where('kode_aset', '!=', $currentKode);
        })
        ->pluck('kode_aset');

    return [
        'kendaraan' => AsetKendaraan::select(
            'kode_aset',
            'nama_kendaraan as nama'
        )
        ->where('kondisi', 'Baik')
        ->whereNotIn('kode_aset', $dipinjam)
        ->get(),

        'elektronik' => AsetElektronik::select(
            'kode_aset',
            'nama_elektronik as nama'
        )
        ->where('kondisi', 'Baik')
        ->whereNotIn('kode_aset', $dipinjam)
        ->get(),

        'perabot_kantor' => AsetPerabotKantor::select(
            'kode_aset',
            'nama_perabot as nama'
        )
        ->where('kondisi', 'Baik')
        ->whereNotIn('kode_aset', $dipinjam)
        ->get(),
    ];
}
}