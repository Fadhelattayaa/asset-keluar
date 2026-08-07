@extends('layouts.app')

@section('title', 'Detail Pemeliharaan Aset')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Pemeliharaan Aset</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>{{ $data->nama_aset }}</strong>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>

                    <tr>
                        <th width="35%">No Pemeliharaan</th>
                        <td>{{ $data->no_pemeliharaan }}</td>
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
                        <th>Jenis Pemeliharaan</th>
                        <td>{{ $data->jenis_pemeliharaan }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Pemeliharaan</th>
                        <td>
                            {{ $data->tanggal_pemeliharaan
                                ? \Carbon\Carbon::parse($data->tanggal_pemeliharaan)->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>
                    
                    <tr>
                        <th>Biaya Pemeliharaan</th>
                        <td>
                            Rp {{ number_format($data->biaya ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>

                </tbody>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('pemeliharaan_aset.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection