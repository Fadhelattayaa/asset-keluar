@extends('layouts.app')

@section('title', 'Detail Asset Kendaraan')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Asset Kendaraan</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>{{ $asetKendaraan->nama_kendaraan }}</strong>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="35%">Kode Aset</th>
                        <td>{{ $asetKendaraan->kode_aset }}</td>
                    </tr>

                    <tr>
                        <th class="text-center align-middle">Foto Kendaraan</th>
                        <td>
                            @if($asetKendaraan->foto)
                                <img src="{{ asset('storage/' . $asetKendaraan->foto) }}"
                                     alt="Foto Kendaraan"
                                     class="img-thumbnail"
                                     style="max-width:300px;">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Nama Kendaraan</th>
                        <td>{{ $asetKendaraan->nama_kendaraan }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kendaraan</th>
                        <td>{{ $asetKendaraan->jenis_kendaraan }}</td>
                    </tr>
                    <tr>
                        <th>Merek</th>
                        <td>{{ $asetKendaraan->merek }}</td>
                    </tr>
                    <tr>
                        <th>No Polisi</th>
                        <td>{{ $asetKendaraan->nomor_polisi }}</td>
                    </tr>
                    <tr>
                        <th>No Rangka</th>
                        <td>{{ $asetKendaraan->nomor_rangka }}</td>
                    </tr>
                    <tr>
                        <th>No Mesin</th>
                        <td>{{ $asetKendaraan->nomor_mesin }}</td>
                    </tr>
                    <tr>
                        <th>No BPKB</th>
                        <td>{{ $asetKendaraan->nomor_bpkb }}</td>
                    </tr>
                    <tr>
                        <th>Asal Perolehan</th>
                        <td>{{ $asetKendaraan->asalPerolehan->nama_asal_perolehan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Perolehan</th>
                        <td>
                            {{ $asetKendaraan->tanggal_perolehan
                                ? \Carbon\Carbon::parse($asetKendaraan->tanggal_perolehan)->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Kondisi</th>
                        <td>
                            <span class="badge
                                {{ $asetKendaraan->kondisi == 'Baik'
                                    ? 'bg-success text-white'
                                    : ($asetKendaraan->kondisi == 'Kurang baik'
                                        ? 'bg-warning text-dark'
                                        : 'bg-danger text-white') }}">
                                {{ $asetKendaraan->kondisi }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td class="text-center">{{ $asetKendaraan->keterangan ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('aset_kendaraan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection