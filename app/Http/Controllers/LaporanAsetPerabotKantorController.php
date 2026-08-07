<?php

namespace App\Http\Controllers;

use App\Models\AsetPerabotKantor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanAsetPerabotKantorController extends Controller
{
    /**
     * Halaman laporan
     */
    public function index(Request $request)
    {
        $query = AsetPerabotKantor::with('asalPerolehan');

        // Filter tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_perolehan', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $asetPerabotKantor = $query->get();

        return view('laporan_aset_perabot_kantor.index', compact('asetPerabotKantor'));
    }

    /**
     * Export PDF
     */
    public function cetak(Request $request)
    {
        $query = AsetPerabotKantor::with('asalPerolehan');

        // Filter tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_perolehan', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('laporan_aset_perabot_kantor.cetak', [
            'data' => $data,
            'tanggal_awal' => $request->tanggal_awal,
            'tanggal_akhir' => $request->tanggal_akhir,
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-aset-perabot-kantor.pdf');
    }
}