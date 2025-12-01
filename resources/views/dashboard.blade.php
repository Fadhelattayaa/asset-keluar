@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold text-dark mb-4">{{ $title ?? 'Dashboard' }}</h3>

    {{-- SUPERADMIN --}}
    @role('Superadmin')
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card dashboard-card bg-gradient-primary">
                <div class="card-body text-center text-white">
                    <i class="bi bi-box dashboard-icon"></i>
                    <h5>Total Asset</h5>
                    <p class="dashboard-value">{{ $total_asset ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dashboard-card bg-gradient-success">
                <div class="card-body text-center text-white">
                    <i class="bi bi-box-arrow-up-right dashboard-icon"></i>
                    <h5>Total Asset Keluar</h5>
                    <p class="dashboard-value">{{ $total_asset_keluar ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dashboard-card bg-gradient-warning">
                <div class="card-body text-center text-white">
                    <i class="bi bi-people dashboard-icon"></i>
                    <h5>Total User</h5>
                    <p class="dashboard-value">{{ $total_user ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dashboard-card bg-gradient-danger">
                <div class="card-body text-center text-white">
                    <i class="bi bi-person-vcard dashboard-icon"></i>
                    <h5>Total Peminjam</h5>
                    <p class="dashboard-value">{{ $total_peminjam ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
    @endrole

    {{-- ADMIN --}}
    @role('Admin')
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card dashboard-card bg-gradient-primary text-white">
                <div class="card-body text-center">
                    <i class="bi bi-box dashboard-icon"></i>
                    <h5>Total Asset</h5>
                    <p class="dashboard-value">{{ $total_asset ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dashboard-card bg-gradient-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-box-arrow-up-right dashboard-icon"></i>
                    <h5>Total Asset Keluar</h5>
                    <p class="dashboard-value">{{ $total_asset_keluar ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dashboard-card bg-gradient-warning text-dark">
                <div class="card-body text-center">
                    <i class="bi bi-person-vcard dashboard-icon"></i>
                    <h5>Total Peminjam</h5>
                    <p class="dashboard-value">{{ $total_peminjam ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
    @endrole

    {{-- PETUGAS LAPANGAN --}}
    @role('Petugas lapangan')
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card dashboard-card bg-gradient-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-arrow-left-right dashboard-icon"></i>
                    <h5>Total Asset Keluar</h5>
                    <p class="dashboard-value">{{ $total_asset_keluar ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dashboard-card bg-gradient-warning text-dark">
                <div class="card-body text-center">
                    <i class="bi bi-hourglass-split dashboard-icon"></i>
                    <h5>Asset Keluar Aktif</h5>
                    <p class="dashboard-value">{{ $total_asset_aktif ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
    @endrole

    {{-- KEPALA DINAS --}}
    @role('Kepala Dinas')
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card dashboard-card bg-gradient-primary text-white">
                <div class="card-body text-center">
                    <i class="bi bi-box dashboard-icon"></i>
                    <h5>Total Asset</h5>
                    <p class="dashboard-value">{{ $total_asset ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card dashboard-card bg-gradient-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-box-arrow-up-right dashboard-icon"></i>
                    <h5>Total Asset Keluar</h5>
                    <p class="dashboard-value">{{ $total_asset_keluar ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
    @endrole

    {{-- DEFAULT --}}
    @unlessrole('Superadmin|Admin|Petugas lapangan|Kepala Dinas')
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card dashboard-card bg-gradient-primary text-white">
                <div class="card-body text-center">
                    <i class="bi bi-box dashboard-icon"></i>
                    <h5>Total Asset</h5>
                    <p class="dashboard-value">{{ $total_asset ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dashboard-card bg-gradient-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-box-arrow-up-right dashboard-icon"></i>
                    <h5>Total Asset Keluar</h5>
                    <p class="dashboard-value">{{ $total_asset_keluar ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dashboard-card bg-gradient-warning text-dark">
                <div class="card-body text-center">
                    <i class="bi bi-person-vcard dashboard-icon"></i>
                    <h5>Total Peminjam</h5>
                    <p class="dashboard-value">{{ $total_peminjam ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>
    @endunlessrole


    {{-- LOG ACTIVITY - SUPERADMIN & ADMIN --}}
    @role('Superadmin|Admin')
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
                            <td>
                                @if($log->causer)
                                    {{ $log->causer->name }}
                                    <small class="text-muted">
                                        ({{ $log->causer->getRoleNames()->implode(', ') }})
                                    </small>
                                @else
                                    -
                                @endif
                            </td>
                            @php
                                $props = $log->properties instanceof \Illuminate\Support\Collection
                                    ? $log->properties
                                    : collect($log->properties ?? []);
                            @endphp
                            <td>
                                {{ $log->description }}

                                {{-- Detail tambahan dari properties --}}
                                @if($props->isNotEmpty())
                                    <br>
                                    <small class="text-muted">
                                        {{-- dari Asset --}}
                                        @if($props->get('nama_barang'))
                                            Nama barang: {{ $props->get('nama_barang') }};
                                        @endif
                                        @if($props->get('register'))
                                            Register: {{ $props->get('register') }};
                                        @endif
                                        @if($props->get('merk'))
                                            Merk: {{ $props->get('merk') }};
                                        @endif

                                        {{-- dari Asset Keluar pakai struktur baru --}}
                                        @php
                                            $keterangan   = $props->get('keterangan');
                                            $labelPihak   = $props->get('label_pihak');
                                            $pihak        = $props->get('pihak');
                                            $titik        = $props->get('titik_koordinat');
                                        @endphp

                                        @if($pihak)
                                            {{-- label_pihak sudah di-set di controller: Penempatan / Penerima / Peminjam --}}
                                            {{ $labelPihak ?? 'Pihak' }}: {{ $pihak }};
                                        @elseif($props->get('peminjam'))
                                            {{-- fallback log lama --}}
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
