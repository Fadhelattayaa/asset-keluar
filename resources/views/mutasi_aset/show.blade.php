@extends('layouts.app')

@section('title', 'Detail Mutasi Aset')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Mutasi Aset</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>{{ $data->nama_aset }}</strong>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>

                    <tr>
                        <th width="35%">No Mutasi</th>
                        <td>{{ $data->no_mutasi }}</td>
                    </tr>

                    <tr>
                        <th>Jenis Aset</th>
                        <td>{{ ucfirst($data->jenis_aset) }}</td>
                    </tr>

                    <tr>
                        <th>Kode Aset</th>
                        <td>{{ $data->kode_aset }}</td>
                    </tr>

                    <tr>
                        <th>Nama Aset</th>
                        <td>{{ $data->nama_aset }}</td>
                    </tr>

                    <tr>
                        <th>Lokasi Lama</th>
                        <td>{{ $data->lokasi_lama }}</td>
                    </tr>

                    <tr>
                        <th>Lokasi Baru</th>
                        <td>{{ $data->lokasi_baru }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Mutasi</th>
                        <td>
                            {{ $data->tanggal_mutasi
                                ? \Carbon\Carbon::parse($data->tanggal_mutasi)->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>

                </tbody>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('mutasi_aset.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection