@extends('layouts.app')

@section('title', 'Detail Peminjam')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Detail Peminjam</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 200px;">Nama</th>
                    <td>{{ $peminjam->nama }}</td>
                </tr>
                <tr>
                    <th>Kontak</th>
                    <td>{{ $peminjam->kontak }}</td>
                </tr>
                <tr>
                    <th>Jenis Peminjam</th>
                    <td>{{ $peminjam->jenis_peminjam }}</td>
                </tr>
                <tr>
                    <th>Instansi</th>
                    <td>{{ $peminjam->instansi ?? 'Tidak ada instansi' }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $peminjam->alamat }}</td>
                </tr>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
