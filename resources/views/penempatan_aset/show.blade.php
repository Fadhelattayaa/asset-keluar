@extends('layouts.app')

@section('title', 'Detail Penempatan Aset')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Aset Penempatan</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>{{ $data->nama_aset }}</strong>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>

                    <tr>
                        <th width="35%">No Penempatan</th>
                        <td>{{ $data->no_penempatan }}</td>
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
                        <th>Lokasi</th>
                        <td>{{ $data->lokasi }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Penempatan</th>
                        <td>
                            {{ $data->tanggal_penempatan
                                ? \Carbon\Carbon::parse($data->tanggal_penempatan)->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>

                </tbody>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('penempatan_aset.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection