@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mt-1">
    <h3 class="fw-bold text-dark mb-4">{{ $title ?? 'Dashboard' }}</h3>

    {{-- DASHBOARD UMUM --}}
    <div class="row g-4">

        <!-- Total Aset Kendaraan -->
        <div class="col-md-3">
            <div class="card dashboard-card bg-gradient-primary">
                <div class="card-body text-center text-white">
                    <h5>Total Aset Kendaraan</h5>
                    <p class="dashboard-value">{{ $total_aset_kendaraan ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Aset Elektronik -->
        <div class="col-md-3">
            <div class="card dashboard-card bg-gradient-success">
                <div class="card-body text-center text-white">
                    <h5>Total Aset Elektronik</h5>
                    <p class="dashboard-value">{{ $total_aset_elektronik ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Aset Perabot Kantor -->
        <div class="col-md-3">
            <div class="card dashboard-card bg-gradient-warning">
                <div class="card-body text-center text-white">
                    <h5>Total Aset Perabot Kantor</h5>
                    <p class="dashboard-value">{{ $total_aset_perabot_kantor ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Peminjam -->
        <div class="col-md-3">
            <div class="card dashboard-card bg-gradient-danger">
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
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#6610f2,#4c0eb9);">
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
            <div class="card dashboard-card" style="background:linear-gradient(135deg,#dc3545,#b02a37);">
                <div class="card-body text-center text-white">
                    <h5>Total Penghapusan Aset</h5>
                    <p class="dashboard-value">{{ $total_penghapusan_aset ?? 0 }}</p>
                </div>
            </div>
        </div>

    </div>

    {{-- LOG ACTIVITY - SUPERADMIN & ADMIN --}}
    @role('Admin')
    <div class="mt-5">
        <h4 class="fw-bold mb-3">Log Aktivitas Sistem</h4>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th>Model</th>
                            <th>ID Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->timezone('Asia/Makassar')->format('d-m-Y H:i') }}</td>
                            <td>{{ $log->causer->username ?? '-' }}</td>

                            @php
                                $props = $log->properties instanceof \Illuminate\Support\Collection
                                    ? $log->properties
                                    : collect($log->properties ?? []);
                            @endphp

                            <td>
                                {{ $log->description }}

                                @if($props->isNotEmpty())
                                    <br>
                                    <small class="text-muted">

                                        @if($props->get('nama_barang'))
                                            Nama barang: {{ $props->get('nama_barang') }};
                                        @endif

                                        @if($props->get('register'))
                                            Register: {{ $props->get('register') }};
                                        @endif

                                        @if($props->get('merk'))
                                            Merk: {{ $props->get('merk') }};
                                        @endif

                                        @php
                                            $keterangan = $props->get('keterangan');
                                            $labelPihak = $props->get('label_pihak');
                                            $pihak = $props->get('pihak');
                                            $titik = $props->get('titik_koordinat');
                                        @endphp

                                        @if($pihak)
                                            {{ $labelPihak ?? 'Pihak' }}: {{ $pihak }};
                                        @elseif($props->get('peminjam'))
                                            Peminjam: {{ $props->get('peminjam') }};
                                        @endif

                                        @if($keterangan)
                                            Keterangan: {{ $keterangan }};
                                        @endif

                                        @if($props->get('tanggal_mulai'))
                                            Mulai: {{ $props->get('tanggal_mulai') }};
                                        @endif

                                        @if($props->get('tanggal_akhir'))
                                            Berakhir: {{ $props->get('tanggal_akhir') }};
                                        @endif

                                        @if($titik && !$pihak && ($keterangan !== 'penempatan'))
                                            Titik: {{ $titik }};
                                        @endif

                                    </small>
                                @endif
                            </td>

                            <td>{{ class_basename($log->subject_type) }}</td>
                            <td>{{ $log->subject_id }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endrole

</div>
@endsection