<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPeminjamController extends Controller
{
    /**
     * Halaman laporan
     */
    public function index()
    {
        $peminjam = Peminjam::all();

        return view('laporan_peminjam.index', compact('peminjam'));
    }

    /**
     * Export PDF
     */
    public function cetak()
    {
        $peminjam = Peminjam::all();

        // Total data
        $totalPeminjam = $peminjam->count();

        $pdf = Pdf::loadView('laporan_peminjam.cetak', [
            'peminjam' => $peminjam,
            'totalPeminjam' => $totalPeminjam,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-peminjam.pdf');
    }
}