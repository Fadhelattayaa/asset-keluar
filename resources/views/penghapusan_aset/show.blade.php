@extends('layouts.app')

@section('title', 'Detail Penghapusan Aset')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Penghapusan Aset</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>{{ $data->nama_aset }}</strong>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>

                    <tr>
                        <th width="35%">No Penghapusan</th>
                        <td>{{ $data->no_penghapusan }}</td>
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
                        <th>Tanggal Penghapusan</th>
                        <td>
                            {{ $data->tanggal_penghapusan
                                ? \Carbon\Carbon::parse($data->tanggal_penghapusan)->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Metode Penghapusan</th>
                        <td>{{ ucfirst($data->metode_penghapusan) }}</td>
                    </tr>

                    <tr>
                        <th>Alasan Penghapusan</th>
                        <td>{{ $data->alasan_penghapusan }}</td>
                    </tr>

                </tbody>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('penghapusan_aset.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection