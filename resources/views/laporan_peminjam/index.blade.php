@extends('layouts.app')

@section('title', 'Laporan Peminjam')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="fa fa-user-check me-2"></i>
            Laporan Peminjam
        </h4>

        @can('cetak-laporan-peminjam')
        <a href="{{ route('laporan-peminjam.cetak') }}"
           class="btn btn-danger">
            <i class="fa fa-print me-1"></i>
            Cetak
        </a>
        @endcan
    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kontak</th>
                            <th>Instansi</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($peminjam as $item)

                        <tr>

                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->nama }}
                            </td>

                            <td>
                                {{ $item->kontak ?? '-' }}
                            </td>

                            <td>
                                {{ $item->instansi ?? '-' }}
                            </td>

                            <td>
                                {{ $item->alamat ?? '-' }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="5" class="text-center">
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