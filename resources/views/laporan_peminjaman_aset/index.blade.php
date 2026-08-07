@extends('layouts.app')

@section('title', 'Laporan Peminjaman Aset')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="fa fa-handshake me-2"></i>
            Laporan Peminjaman Aset
        </h4>

        @can('cetak-laporan-peminjaman_aset')
        <a href="{{ route('laporan-peminjaman_aset.cetak', [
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
            <form method="GET" action="{{ route('laporan-peminjaman_aset.index') }}">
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

                        <a href="{{ route('laporan-peminjaman_aset.index') }}"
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
                            <th>No Peminjaman</th>
                            <th>Jenis Aset</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($data as $item)

                        <tr>

                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td>{{ $item->no_peminjaman }}</td>

                            <td class="text-center">
                                {{ ucfirst(str_replace('_', ' ', $item->jenis_aset)) }}
                            </td>

                            <td>{{ $item->kode_aset ?? '-' }}</td>

                            <td>{{ $item->nama_aset ?? '-' }}</td>

                            <td>
                                {{ $item->user->username ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_pinjam
                                    ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_kembali
                                    ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td class="text-center">

                                @if($item->status == 'Menunggu')

                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>

                                @elseif($item->status == 'Disetujui')

                                    <span class="badge bg-success">
                                        Disetujui
                                    </span>

                                @elseif($item->status == 'Ditolak')

                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>

                                @elseif($item->status == 'Selesai')

                                    <span class="badge bg-info">
                                        Selesai
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        {{ $item->status }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="9" class="text-center">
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