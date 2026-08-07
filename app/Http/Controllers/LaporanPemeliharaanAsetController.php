<?php

namespace App\Http\Controllers;

use App\Models\PemeliharaanAset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanPemeliharaanAsetController extends Controller
{
    /**
     * Halaman laporan
     */
    public function index(Request $request)
    {
        $query = PemeliharaanAset::query();

        // Filter tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_pemeliharaan', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $data = $query->get();

        return view('laporan_pemeliharaan_aset.index', compact('data'));
    }

    /**
     * Export PDF
     */
    public function cetak(Request $request)
    {
        $query = PemeliharaanAset::query();

        // Filter tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_pemeliharaan', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('laporan_pemeliharaan_aset.cetak', [
            'data' => $data,
            'tanggal_awal' => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-pemeliharaan-aset.pdf');
    }
}