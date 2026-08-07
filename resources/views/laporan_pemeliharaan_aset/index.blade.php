@extends('layouts.app')

@section('title', 'Laporan Pemeliharaan Aset')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="fa fa-tools me-2"></i>
            Laporan Pemeliharaan Aset
        </h4>

        @can('cetak-laporan-pemeliharaan_aset')
        <a href="{{ route('laporan-pemeliharaan_aset.cetak', [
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
            <form method="GET" action="{{ route('laporan-pemeliharaan_aset.index') }}">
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

                        <a href="{{ route('laporan-pemeliharaan_aset.index') }}"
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
                            <th>No Pemeliharaan</th>
                            <th>Jenis Aset</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Jenis Pemeliharaan</th>
                            <th>Tanggal Pemeliharaan</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($data as $item)

                        <tr>

                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td>{{ $item->no_pemeliharaan }}</td>

                            <td class="text-center">
                                {{ ucfirst(str_replace('_', ' ', $item->jenis_aset)) }}
                            </td>

                            <td>{{ $item->kode_aset ?? '-' }}</td>

                            <td>{{ $item->nama_aset ?? '-' }}</td>

                            <td>{{ $item->jenis_pemeliharaan ?? '-' }}</td>

                            <td>
                                {{ $item->tanggal_pemeliharaan
                                    ? \Carbon\Carbon::parse($item->tanggal_pemeliharaan)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td class="text-end">
                                Rp {{ number_format($item->biaya ?? 0, 0, ',', '.') }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center">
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