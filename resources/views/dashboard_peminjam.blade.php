@extends('layouts.app')

@section('title', 'Dashboard Peminjam')

@section('content')
<div class="container">

    <h3 class="mb-4">Dashboard Peminjam</h3>

    {{-- ================= CARD ================= --}}
    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body text-center">
                    <h5>Total Pengajuan</h5>
                    <h2>{{ $total_pengajuan }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark shadow-sm">
                <div class="card-body text-center">
                    <h5>Menunggu</h5>
                    <h2>{{ $menunggu }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body text-center">
                    <h5>Disetujui</h5>
                    <h2>{{ $disetujui }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body text-center">
                    <h5>Ditolak</h5>
                    <h2>{{ $ditolak }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- ================= RIWAYAT PEMINJAMAN ================= --}}
    <div class="card shadow-sm mt-4">

        <div class="card-header bg-white">
            <h5 class="mb-0">Riwayat Pengajuan Peminjaman Aset</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>No Peminjaman</th>
                            <th>Jenis Aset</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($riwayatPeminjaman as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->no_peminjaman }}</td>

                            <td>{{ ucfirst(str_replace('_',' ',$item->jenis_aset)) }}</td>

                            <td>{{ $item->kode_aset }}</td>

                            <td>{{ $item->nama_aset }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}
                            </td>

                            <td>
                                @if($item->tanggal_kembali)
                                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>

                                <span class="badge
                                @if($item->status=='Menunggu')
                                    bg-warning text-dark
                                @elseif($item->status=='Disetujui')
                                    bg-success
                                @elseif($item->status=='Ditolak')
                                    bg-danger
                                @elseif($item->status=='Selesai')
                                    bg-info text-dark
                                @endif">

                                    {{ $item->status }}

                                </span>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada pengajuan peminjaman aset.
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