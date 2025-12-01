@extends('layouts.app')

@section('title', 'Detail Asset')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Detail Asset</h5>
        </div>
        <div class="card-body">
            {{-- Detail Asset --}}
            <table class="table table-bordered">
                <tr>
                    <th style="width: 200px;">Register</th>
                    <td>{{ $asset->register }}</td>
                </tr>
                <tr>
                    <th>Kode Barang</th>
                    <td>{{ $asset->barang->kode_barang ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <td>{{ $asset->barang->nama_barang ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Model</th>
                    <td>{{ $asset->model_type }}</td>
                </tr>
                <tr>
                    <th>Merk</th>
                    <td>{{ $asset->merk }}</td>
                </tr>
                <tr>
                    <th>Bahan</th>
                    <td>{{ $asset->bahan }}</td>
                </tr>
                <tr>
                    <th>Kondisi</th>
                     <td>
                         @if($asset->kondisi == 'baik')
                             <span class="badge bg-success px-3 py-2 text-white">Baik</span>
                         @elseif($asset->kondisi == 'kurang baik')
                             <span class="badge bg-warning px-3 py-2 text-dark">Kurang Baik</span>
                         @elseif($asset->kondisi == 'rusak berat')
                             <span class="badge bg-danger px-3 py-2 text-white">Rusak Berat</span>
                         @else
                             <span class="badge bg-secondary px-3 py-2 text-white">{{ $asset->kondisi ?? '-' }}</span>
                         @endif
                     </td>
                </tr>
                <tr>
                    <th>Asal Perolehan</th>
                    <td>{{ $asset->asalPerolehan->nama_asal_perolehan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Keterangan</th>
                    <td>
                        @if($asset->keterangan == 'tersedia')
                            <span class="badge bg-success px-3 py-2 text-white">Tersedia</span>
                        @elseif($asset->keterangan == 'dihibahkan')
                            <span class="badge bg-info px-3 py-2 text-dark">Dihibahkan</span>
                        @elseif($asset->keterangan == 'peminjaman')
                            <span class="badge bg-warning px-3 py-2 text-dark">Peminjaman</span>
                        @elseif($asset->keterangan == 'penempatan')
                            <span class="badge px-3 py-2 text-white" style="background-color:#6f42c1;">Penempatan</span>
                        @else
                            <span class="badge bg-dark px-3 py-2 text-white">{{ $asset->keterangan ?? '-' }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Tanggal Perolehan</th>
                    <td>{{ $asset->tanggal_perolehan ? \Carbon\Carbon::parse($asset->tanggal_perolehan)->format('d-m-Y') : '-' }}</td>
                </tr>
            </table>

            {{-- Data Kendaraan --}}
            @if ($asset->no_rangka || $asset->no_mesin || $asset->no_polisi || $asset->no_bpkb)
                <h6 class="mt-4">Data Kendaraan</h6>
                <table class="table table-bordered">
                    @if ($asset->no_rangka)
                        <tr>
                            <th style="width: 200px;">No. Rangka</th>
                            <td>{{ $asset->no_rangka }}</td>
                        </tr>
                    @endif
                    @if ($asset->no_mesin)
                        <tr>
                            <th>No. Mesin</th>
                            <td>{{ $asset->no_mesin }}</td>
                        </tr>
                    @endif
                    @if ($asset->no_polisi)
                        <tr>
                            <th>No. Polisi</th>
                            <td>{{ $asset->no_polisi }}</td>
                        </tr>
                    @endif
                    @if ($asset->no_bpkb)
                        <tr>
                            <th>No. BPKB</th>
                            <td>{{ $asset->no_bpkb }}</td>
                        </tr>
                    @endif
                </table>
            @endif

            {{-- 🔹 Data Asset Keluar (dengan tampilan seperti Detail Asset) --}}
            <h6 class="mt-4">Riwayat asset keluar</h6>

           @forelse ($asset->assetKeluar as $keluar)
            <table class="table table-bordered">
                
                @php
                    // Tentukan LABEL berdasarkan keterangan
                    if ($keluar->keterangan === 'peminjaman') {
                        $labelNama = 'Nama Peminjam';
                    } elseif ($keluar->keterangan === 'dihibahkan') {
                        $labelNama = 'Nama Penerima';
                    } elseif ($keluar->keterangan === 'dikembalikan') {
                        $labelNama = 'Nama Peminjam';
                    } else {
                        // penempatan
                        $labelNama = 'Nama Peminjam/Penerima';
                    }
                @endphp
        
                {{-- Nama Peminjam / Penerima --}}
                <tr>
                    <th style="width: 200px;">{{ $labelNama }}</th>
                    <td>
                        @if($keluar->keterangan === 'penempatan')
                            -
                        @else
                            @if($keluar->peminjam)
                                {{ $keluar->peminjam->nama }}
                    
                                {{-- Jika instansi --}}
                                @if($keluar->peminjam->jenis_peminjam === 'Instansi' && $keluar->peminjam->instansi)
                                    ({{ $keluar->peminjam->instansi }})
                                @endif
                            @else
                                -
                            @endif
                        @endif
                    </td>
                </tr>
            
                {{-- Titik Koordinat --}}
                <tr>
                    <th>Titik Koordinat</th>
                    <td>{{ $keluar->titik_koordinat ?? '-' }}</td>
                </tr>
            
                {{-- Tanggal --}}
                <tr>
                    <th>Tanggal Mulai</th>
                    <td>{{ $keluar->tanggal_mulai ? \Carbon\Carbon::parse($keluar->tanggal_mulai)->format('d-m-Y') : '-' }}</td>
                </tr>
            
                <tr>
                    <th>Tanggal Berakhir</th>
                    <td>{{ $keluar->tanggal_berakhir ? \Carbon\Carbon::parse($keluar->tanggal_berakhir)->format('d-m-Y') : '-' }}</td>
                </tr>
            
            </table>
        @empty
            <div class="alert alert-secondary mt-2">Belum ada data peminjaman / penerima.</div>
        @endforelse


            {{-- Tombol kembali --}}
            <div class="mt-3 text-end">
                <a href="{{ route('asset.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
