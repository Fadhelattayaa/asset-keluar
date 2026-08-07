@extends('layouts.app')

@section('title', 'Detail Peminjaman Aset')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Peminjaman Aset</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>{{ $peminjamanAset->nama_aset }}</strong>
        </div>

        <div class="card-body">
            <table class="table table-bordered align-middle">
                <tbody>

                    <tr>
                        <th width="35%" class="text-nowrap">No Peminjaman</th>
                        <td>{{ $peminjamanAset->no_peminjaman }}</td>
                    </tr>

                    <tr>
                        <th class="text-nowrap">Jenis Aset</th>
                        <td>{{ ucfirst(str_replace('_', ' ', $peminjamanAset->jenis_aset)) }}</td>
                    </tr>

                    <tr>
                        <th class="text-nowrap">Kode Aset</th>
                        <td>{{ $peminjamanAset->kode_aset }}</td>
                    </tr>

                    <tr>
                        <th class="text-nowrap">Nama Aset</th>
                        <td>{{ $peminjamanAset->nama_aset }}</td>
                    </tr>

                    <tr>
                        <th class="text-nowrap">Peminjam</th>
                        <td>
                            {{ $peminjamanAset->user->username ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th class="text-nowrap">Tanggal Pinjam</th>
                        <td>
                            {{ $peminjamanAset->tanggal_pinjam
                                ? \Carbon\Carbon::parse($peminjamanAset->tanggal_pinjam)->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th class="text-nowrap">Tanggal Kembali</th>
                        <td>
                            {{ $peminjamanAset->tanggal_kembali
                                ? \Carbon\Carbon::parse($peminjamanAset->tanggal_kembali)->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th class="text-nowrap">Status</th>
                        <td>
                            <span class="badge
                                @if($peminjamanAset->status == 'Menunggu')
                                    bg-warning text-dark
                                @elseif($peminjamanAset->status == 'Disetujui')
                                    bg-success
                                @elseif($peminjamanAset->status == 'Ditolak')
                                    bg-danger
                                @elseif($peminjamanAset->status == 'Selesai')
                                    bg-info
                                @endif">
                                {{ $peminjamanAset->status }}
                            </span>
                        </td>
                    </tr>

                </tbody>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('peminjaman_aset.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection