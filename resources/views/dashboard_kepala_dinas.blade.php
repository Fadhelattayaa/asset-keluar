@extends('layouts.app')

@section('title', 'Dashboard Kepala Dinas')

@section('content')
<div class="container mt-1">
    <h3 class="fw-bold text-dark mb-4">{{ $title ?? 'Dashboard Kepala Dinas' }}</h3>

    <div class="row g-4">

        <!-- Total Aset Kendaraan -->
        <div class="col-md-3">
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#0d6efd,#0b5ed7);">
                <div class="card-body text-center text-white">
                    <h5>Total Aset Kendaraan</h5>
                    <p class="dashboard-value">{{ $total_aset_kendaraan ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Aset Elektronik -->
        <div class="col-md-3">
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#28a745,#198754);">
                <div class="card-body text-center text-white">
                    <h5>Total Aset Elektronik</h5>
                    <p class="dashboard-value">{{ $total_aset_elektronik ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Aset Perabot Kantor -->
        <div class="col-md-3">
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#ffc107,#fd7e14);">
                <div class="card-body text-center text-white">
                    <h5>Total Aset Perabot Kantor</h5>
                    <p class="dashboard-value">{{ $total_aset_perabot_kantor ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Peminjam -->
        <div class="col-md-3">
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#dc3545,#b02a37);">
                <div class="card-body text-center text-white">
                    <h5>Total Peminjam</h5>
                    <p class="dashboard-value">{{ $total_peminjam ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Peminjaman Aset -->
        <div class="col-md-3">
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#0dcaf0,#0d6efd);">
                <div class="card-body text-center text-white">
                    <h5>Total Peminjaman Aset</h5>
                    <p class="dashboard-value">{{ $total_peminjaman_aset ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Penempatan Aset -->
        <div class="col-md-3">
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#6c757d,#343a40);">
                <div class="card-body text-center text-white">
                    <h5>Total Penempatan Aset</h5>
                    <p class="dashboard-value">{{ $total_penempatan_aset ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Mutasi Aset -->
        <div class="col-md-3">
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#6610f2,#6f42c1);">
                <div class="card-body text-center text-white">
                    <h5>Total Mutasi Aset</h5>
                    <p class="dashboard-value">{{ $total_mutasi_aset ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Pemeliharaan Aset -->
        <div class="col-md-3">
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#20c997,#198754);">
                <div class="card-body text-center text-white">
                    <h5>Total Pemeliharaan Aset</h5>
                    <p class="dashboard-value">{{ $total_pemeliharaan_aset ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Penghapusan Aset -->
        <div class="col-md-3">
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#e83e8c,#dc3545);">
                <div class="card-body text-center text-white">
                    <h5>Total Penghapusan Aset</h5>
                    <p class="dashboard-value">{{ $total_penghapusan_aset ?? 0 }}</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection