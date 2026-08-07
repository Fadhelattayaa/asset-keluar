@extends('layouts.app')

@section('title', 'Detail Aset Perabot Kantor')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Aset Perabot Kantor</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>{{ $asetPerabotKantor->nama_perabot }}</strong>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>

                    <tr>
                        <th width="35%">Kode Aset</th>
                        <td>{{ $asetPerabotKantor->kode_aset }}</td>
                    </tr>

                    {{-- FOTO PERABOT --}}
                    <tr>
                        <th class="text-center align-middle">Foto Perabot</th>
                        <td>
                            @if($asetPerabotKantor->foto)
                                <img src="{{ asset('storage/' . $asetPerabotKantor->foto) }}"
                                     alt="Foto Perabot"
                                     class="img-thumbnail"
                                     style="max-width:300px;">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Nama Perabot</th>
                        <td>{{ $asetPerabotKantor->nama_perabot }}</td>
                    </tr>

                    <tr>
                        <th>Jenis Perabot</th>
                        <td>{{ $asetPerabotKantor->jenis_perabot ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Bahan</th>
                        <td>{{ $asetPerabotKantor->bahan ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Merek</th>
                        <td>{{ $asetPerabotKantor->merek ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Jumlah</th>
                        <td>{{ $asetPerabotKantor->jumlah }}</td>
                    </tr>

                    <tr>
                        <th>Asal Perolehan</th>
                        <td>{{ $asetPerabotKantor->asalPerolehan->nama_asal_perolehan ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Perolehan</th>
                        <td>
                            {{ $asetPerabotKantor->tanggal_perolehan
                                ? \Carbon\Carbon::parse($asetPerabotKantor->tanggal_perolehan)->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Kondisi</th>
                        <td>
                            <span class="badge
                                {{ $asetPerabotKantor->kondisi == 'Baik'
                                    ? 'bg-success text-white'
                                    : ($asetPerabotKantor->kondisi == 'Kurang baik'
                                        ? 'bg-warning text-dark'
                                        : 'bg-danger text-white') }}">
                                {{ $asetPerabotKantor->kondisi }}
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Keterangan</th>
                        <td class="text-center">
                            {{ $asetPerabotKantor->keterangan ?? '-' }}
                        </td>
                    </tr>

                </tbody>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('aset_perabot_kantor.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection