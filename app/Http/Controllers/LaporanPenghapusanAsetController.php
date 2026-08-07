<?php

namespace App\Http\Controllers;

use App\Models\PenghapusanAset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanPenghapusanAsetController extends Controller
{
    /**
     * Halaman laporan
     */
    public function index(Request $request)
    {
        $query = PenghapusanAset::query();

        // Filter tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_penghapusan', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $data = $query->get();

        return view('laporan_penghapusan_aset.index', compact('data'));
    }

    /**
     * Export PDF
     */
    public function cetak(Request $request)
    {
        $query = PenghapusanAset::query();

        // Filter tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_penghapusan', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('laporan_penghapusan_aset.cetak', [
            'data' => $data,
            'tanggal_awal' => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-penghapusan-aset.pdf');
    }
}