@extends('layouts.app')

@section('title', 'Laporan Aset Kendaraan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="fa fa-car me-2"></i>
            Laporan Aset Kendaraan
        </h4>

        @can('cetak-laporan-aset_kendaraan')
        <a href="{{ route('laporan-aset_kendaraan.cetak', [
            'tanggal_awal' => request('tanggal_awal'),
            'tanggal_akhir' => request('tanggal_akhir')
        ]) }}"
           class="btn btn-danger">
            <i class="fa fa-print me-1"></i>
            Cetak
        </a>
        @endcan
    </div>

    <div class="card shadow-sm">

        <div class="card-header">
            <form method="GET" action="{{ route('laporan-aset_kendaraan.index') }}">
                <div class="row align-items-end">

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date"
                               name="tanggal_awal"
                               class="form-control"
                               value="{{ request('tanggal_awal') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-6">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i>
                            Filter
                        </button>

                        <a href="{{ route('laporan-aset_kendaraan.index') }}"
                           class="btn btn-secondary">
                            <i class="fa fa-refresh"></i>
                            Reset
                        </a>

                    </div>

                </div>
            </form>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Kode Aset</th>
                            <th>Jenis Kendaraan</th>
                            <th>Nama Kendaraan</th>
                            <th>Merek</th>
                            <th>Tanggal Perolehan</th>
                            <th>Asal Perolehan</th>
                            <th>No Polisi</th>
                            <th>No Rangka</th>
                            <th>No Mesin</th>
                            <th>No BPKB</th>
                            <th>Kondisi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($asetKendaraan as $item)

                        <tr>

                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td>{{ $item->kode_aset }}</td>

                            <td>{{ $item->jenis_kendaraan }}</td>

                            <td>{{ $item->nama_kendaraan }}</td>

                            <td>{{ $item->merek ?? '-' }}</td>

                            <td>
                                {{ $item->tanggal_perolehan
                                    ? \Carbon\Carbon::parse($item->tanggal_perolehan)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ optional($item->asalPerolehan)->nama_asal_perolehan ?? '-' }}
                            </td>

                            <td>{{ $item->nomor_polisi ?? '-' }}</td>

                            <td>{{ $item->nomor_rangka ?? '-' }}</td>

                            <td>{{ $item->nomor_mesin ?? '-' }}</td>

                            <td>{{ $item->nomor_bpkb ?? '-' }}</td>

                            <td class="text-center">

                                @if($item->kondisi == 'Baik')

                                    <span class="badge bg-success">Baik</span>

                                @elseif($item->kondisi == 'Kurang baik')

                                    <span class="badge bg-warning text-dark">Kurang Baik</span>

                                @elseif($item->kondisi == 'Rusak berat')

                                    <span class="badge bg-danger">Rusak Berat</span>

                                @else

                                    <span class="badge bg-secondary">
                                        {{ $item->kondisi ?? '-' }}
                                    </span>

                                @endif

                            </td>


                        </tr>

                        @empty

                        <tr>
                            <td colspan="12" class="text-center">
                                Data belum tersedia
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
@endsection