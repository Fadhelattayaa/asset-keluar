@extends('layouts.app')

@section('title', 'Detail Aset Elektronik')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Aset Elektronik</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>{{ $asetElektronik->nama_elektronik }}</strong>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>

                    <tr>
                        <th width="35%">Kode Aset</th>
                        <td>{{ $asetElektronik->kode_aset }}</td>
                    </tr>

                    <tr>
                        <th class="text-center align-middle">Foto Elektronik</th>
                        <td>
                            @if($asetElektronik->foto)
                                <img src="{{ asset('storage/' . $asetElektronik->foto) }}"
                                     alt="Foto Elektronik"
                                     class="img-thumbnail"
                                     style="max-width:300px;">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Nama Elektronik</th>
                        <td>{{ $asetElektronik->nama_elektronik }}</td>
                    </tr>

                    <tr>
                        <th>Merek</th>
                        <td>{{ $asetElektronik->merek ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Nomor Seri</th>
                        <td>{{ $asetElektronik->nomor_seri ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Asal Perolehan</th>
                        <td>{{ $asetElektronik->asalPerolehan->nama_asal_perolehan ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Perolehan</th>
                        <td>
                            {{ $asetElektronik->tanggal_perolehan
                                ? \Carbon\Carbon::parse($asetElektronik->tanggal_perolehan)->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Kondisi</th>
                        <td>
                            <span class="badge
                                {{ $asetElektronik->kondisi == 'Baik'
                                    ? 'bg-success text-white'
                                    : ($asetElektronik->kondisi == 'Kurang baik'
                                        ? 'bg-warning text-dark'
                                        : 'bg-danger text-white') }}">
                                {{ $asetElektronik->kondisi }}
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Keterangan</th>
                        <td class="text-center">
                            {{ $asetElektronik->keterangan ?? '-' }}
                        </td>
                    </tr>

                </tbody>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('aset_elektronik.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection