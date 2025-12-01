@extends('layouts.app')

@section('title', 'Detail Asset Keluar')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Detail Asset Keluar</h5>
        </div>
        <div class="card-body">

            @php
                // Tampilkan nama untuk peminjaman, hibah, dan dikembalikan
                $showNama = in_array($assetKeluar->keterangan, [
                    'peminjaman',
                    'dihibahkan',
                    'dikembalikan'
                ]);

                // Tentukan label
                if ($assetKeluar->keterangan == 'peminjaman') {
                    $labelPeminjam = 'Nama Peminjam';

                } elseif ($assetKeluar->keterangan == 'dihibahkan') {
                    $labelPeminjam = 'Nama Penerima';

                } elseif ($assetKeluar->keterangan == 'dikembalikan') {
                    // Pengembalian selalu dari peminjam
                    $labelPeminjam = 'Nama Peminjam';

                } else {
                    $labelPeminjam = null;
                }
            @endphp

            <table class="table table-bordered align-middle">

                <tr>
                    <th style="width: 220px;">Nama Asset</th>
                    <td>{{ $assetKeluar->asset->barang->nama_barang }} - 
                        {{ $assetKeluar->asset->merk }} 
                        ({{ $assetKeluar->asset->register }})
                    </td>
                </tr>

                {{-- Tampilkan kolom nama --}}
                @if($showNama)
                <tr>
                    <th>{{ $labelPeminjam }}</th>
                    <td>
                        @if($assetKeluar->peminjam)
                            {{ $assetKeluar->peminjam->nama }}

                            {{-- Jika jenis instansi tampilkan nama instansi --}}
                            @if($assetKeluar->peminjam->jenis_peminjam === 'Instansi' 
                                && $assetKeluar->peminjam->instansi)
                                ({{ $assetKeluar->peminjam->instansi }})
                            @endif
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endif

                <tr>
                    <th>Titik Koordinat</th>
                    <td>{{ $assetKeluar->titik_koordinat }}</td>
                </tr>

                <tr>
                    <th>Tanggal Mulai</th>
                    <td>{{ $assetKeluar->tanggal_mulai ? \Carbon\Carbon::parse($assetKeluar->tanggal_mulai)->format('d-m-Y'): '-' }}</td>
                </tr>

                <tr>
                    <th>Tanggal Berakhir</th>
                    <td>{{ $assetKeluar->tanggal_berakhir? \Carbon\Carbon::parse($assetKeluar->tanggal_berakhir)->format('d-m-Y'): '-' }}</td>

                </tr>

                <tr>
                    <th>Keterangan</th>
                    <td>
                        @if($assetKeluar->keterangan == 'dihibahkan')
                            <span class="badge bg-info px-3 py-2 text-dark">Dihibahkan</span>
                        @elseif($assetKeluar->keterangan == 'peminjaman')
                            <span class="badge bg-warning px-3 py-2 text-dark">Peminjaman</span>
                        @elseif($assetKeluar->keterangan == 'penempatan')
                            <span class="badge px-3 py-2 text-white" style="background-color:#6f42c1;">Penempatan</span>
                        @elseif($assetKeluar->keterangan == 'dikembalikan')
                            <span class="badge bg-success px-3 py-2 text-white">Dikembalikan</span>
                        @else
                            <span class="badge bg-dark px-3 py-2 text-white">
                                {{ ucfirst($assetKeluar->keterangan) }}
                            </span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Catatan</th>
                    <td>{{ $assetKeluar->catatan ?? '-' }}</td>
                </tr>

                <tr>
                    <th class="text-center align-middle">Foto</th>
                    <td class="text-center">
                        @if($assetKeluar->foto)
                            <div style="display: inline-block; border: 3px solid #000; padding: 8px; border-radius: 10px; background: #f8f9fa;">
                                <img src="{{ asset('storage/'.$assetKeluar->foto) }}" 
                                     alt="Foto Asset" 
                                     style="max-width: 100%; width: 350px; height: auto; border-radius: 8px;">
                            </div>
                        @else
                            <span class="text-muted">Tidak ada foto</span>
                        @endif
                    </td>
                </tr>

            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('asset_keluar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
