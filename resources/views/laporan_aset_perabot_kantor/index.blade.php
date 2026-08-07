@extends('layouts.app')

@section('title', 'Laporan Aset Perabot Kantor')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="fa fa-chair me-2"></i>
            Laporan Aset Perabot Kantor
        </h4>

        @can('cetak-laporan-aset_perabot_kantor')
        <a href="{{ route('laporan-aset_perabot_kantor.cetak', [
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
            <form method="GET" action="{{ route('laporan-aset_perabot_kantor.index') }}">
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

                        <a href="{{ route('laporan-aset_perabot_kantor.index') }}"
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
                            <th>Nama Perabot</th>
                            <th>Jenis Perabot</th>
                            <th>Bahan</th>
                            <th>Merek</th>
                            <th>Jumlah</th>
                            <th>Tanggal Perolehan</th>
                            <th>Asal Perolehan</th>
                            <th>Kondisi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($asetPerabotKantor as $item)

                        <tr>

                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td>{{ $item->kode_aset }}</td>

                            <td>{{ $item->nama_perabot }}</td>

                            <td>{{ $item->jenis_perabot }}</td>

                            <td>{{ $item->bahan ?? '-' }}</td>

                            <td>{{ $item->merek ?? '-' }}</td>

                            <td class="text-center">{{ $item->jumlah }}</td>

                            <td>
                                {{ $item->tanggal_perolehan
                                    ? \Carbon\Carbon::parse($item->tanggal_perolehan)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ optional($item->asalPerolehan)->nama_asal_perolehan ?? '-' }}
                            </td>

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
                            <td colspan="11" class="text-center">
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