<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanAset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanPeminjamanAsetController extends Controller
{
    /**
     * Halaman laporan
     */
    public function index(Request $request)
    {
        $query = PeminjamanAset::with('user');

        // Filter tanggal pinjam
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_pinjam', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $data = $query->get();

        return view('laporan_peminjaman_aset.index', compact('data'));
    }

    /**
     * Export PDF
     */
    public function cetak(Request $request)
    {
        $query = PeminjamanAset::with('user');

        // Filter tanggal pinjam
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_pinjam', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('laporan_peminjaman_aset.cetak', [
            'data' => $data,
            'tanggal_awal' => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-peminjaman-aset.pdf');
    }
}