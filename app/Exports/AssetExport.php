<?php

namespace App\Exports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AssetExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithEvents
{
    public function collection()
    {
        return Asset::with(['barang', 'asalPerolehan', 'assetKeluar.peminjam'])->get();
    }

    public function headings(): array
    {
        return [
            'Kode Barang',
            'Register',
            'Nama Barang',
            'Merk/Type',
            'Bahan',
            'Kondisi',
            'Asal Perolehan',
            'Keterangan',
            'Tanggal Perolehan',
            'No Rangka',
            'No Mesin',
            'No Polisi',
            'No BPKB',
            'Peminjam / Penerima',
            'Tanggal Mulai',
            'Tanggal Berakhir',
            'Titik Koordinat',
        ];
    }

    public function map($asset): array
    {
        $keluar = $asset->assetKeluar->last();

        $tanggalPerolehan = $asset->tanggal_perolehan
            ? \Carbon\Carbon::parse($asset->tanggal_perolehan)->format('d-m-Y')
            : '-';

        $tanggalMulai = $keluar && $keluar->tanggal_mulai
            ? \Carbon\Carbon::parse($keluar->tanggal_mulai)->format('d-m-Y')
            : '-';

        $tanggalBerakhir = $keluar && $keluar->tanggal_berakhir
            ? \Carbon\Carbon::parse($keluar->tanggal_berakhir)->format('d-m-Y')
            : '-';

        // Peminjam
        if ($keluar && $keluar->peminjam) {
            $peminjam = $keluar->peminjam->nama;

            if ($keluar->peminjam->jenis_peminjam === 'Instansi' && $keluar->peminjam->instansi) {
                $peminjam .= ' (' . $keluar->peminjam->instansi . ')';
            }
        } else {
            $peminjam = '-';
        }

        $koordinat = $keluar && $keluar->titik_koordinat ? $keluar->titik_koordinat : '-';

        return [
            $asset->barang->kode_barang ?? '-',
            $asset->register,
            $asset->barang->nama_barang ?? '-',
            $asset->model_type . ' / ' . $asset->merk,
            $asset->bahan,
            $asset->kondisi,
            $asset->asalPerolehan->nama_asal_perolehan ?? '-',
            $asset->keterangan,
            $tanggalPerolehan,
            $asset->no_rangka ?? '-',
            $asset->no_mesin ?? '-',
            $asset->no_polisi ?? '-',
            $asset->no_bpkb ?? '-',
            $peminjam,
            $tanggalMulai,
            $tanggalBerakhir,
            $koordinat,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Heading tebal
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();
                $lastCol = $sheet->getHighestColumn();

                // 🔹 Rata tengah header
                $sheet->getStyle("A1:{$lastCol}1")
                    ->getAlignment()
                    ->setHorizontal('center')
                    ->setVertical('center');

                // 🔹 Rata tengah semua kolom & baris
                $sheet->getStyle("A1:{$lastCol}{$lastRow}")
                    ->getAlignment()
                    ->setHorizontal('center')
                    ->setVertical('center');

                // 🔹 Border semua sel
                $sheet->getStyle("A1:{$lastCol}{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);
            },
        ];
    }
}
