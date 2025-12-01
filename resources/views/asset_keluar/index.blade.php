@extends('layouts.app')

@section('title', 'Data Asset Keluar')

@section('content')
<div class="container-fluid mt-4">
    <h3>Data Asset Keluar</h3>

    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Tombol tambah hanya untuk admin --}}
        @can('tambah-asset_keluar')
            <a href="{{ route('asset_keluar.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-2"></i> Tambah Asset Keluar
            </a>
        @endcan

        {{-- Form pencarian --}}
        <form action="{{ route('asset_keluar.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="form-control me-2" placeholder="Cari asset keluar...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('asset_keluar.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Asset</th>
                            <th>Peminjam / Penerima</th>
                            <th>Keterangan</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Berakhir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assetKeluars as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    {{ $item->asset 
                                        ? $item->asset->barang->nama_barang . ' - ' . $item->asset->merk . ' (' . $item->asset->register . ')' 
                                        : '-' }}
                                </td>
                               <td class="text-center">
                                    @if($item->peminjam)
                                        @if($item->peminjam->jenis_peminjam === 'Instansi')
                                            {{ $item->peminjam->nama }} ({{ $item->peminjam->instansi }})
                                        @else
                                            {{ $item->peminjam->nama }}
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                {{-- Keterangan badge warna --}}
                                <td class="text-center">
                                    @if($item->keterangan == 'dihibahkan')
                                        <span class="badge bg-info text-dark px-3 py-2">Dihibahkan</span>
                                    @elseif($item->keterangan == 'peminjaman')
                                        <span class="badge bg-warning text-dark px-3 py-2">Peminjaman</span>
                                    @elseif($item->keterangan == 'penempatan')
                                        <span class="badge text-white px-3 py-2" style="background-color: #6f42c1;">Penempatan</span>
                                    @elseif($item->keterangan == 'dikembalikan')
                                        <span class="badge bg-success text-white px-3 py-2">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-dark text-white px-3 py-2">{{ $item->keterangan ?? '-' }}</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}
                                </td>

                                <td class="text-center">
                                     {{ $item->tanggal_berakhir  ? \Carbon\Carbon::parse($item->tanggal_berakhir)->format('d-m-Y') : '-' }}
                                </td>

                                {{-- Tombol aksi --}}
                                <td class="text-center">
                                    <div class="d-grid gap-1">
                                        <div class="d-flex justify-content-center gap-1">
                                            {{-- Tombol lokasi --}}
                                            @can('lihat-lokasi-asset_keluar')
                                                @if ($item->titik_koordinat)
                                                    <a href="https://www.google.com/maps/place/{{ $item->titik_koordinat }}" 
                                                       class="btn btn-primary btn-sm text-white" target="_blank">Lokasi</a>
                                                @endif
                                            @endcan
                                            
                                            {{-- Tombol Detail --}}
                                            @can('detail-asset_keluar')
                                                <a href="{{ route('asset_keluar.show', $item->id) }}" 
                                                   class="btn btn-info btn-sm text-dark">Detail</a>
                                            @endcan
                                        </div>
                                    
                                        <div class="d-flex justify-content-center gap-1">
                                            {{-- Tombol Edit --}}
                                            @can('edit-asset_keluar')
                                                <a href="{{ route('asset_keluar.edit', $item->id) }}" 
                                                   class="btn btn-warning btn-sm text-dark">Edit</a>
                                            @endcan
                                             
                                            {{-- Tombol Hapus --}}
                                            @can('hapus-asset_keluar')
                                                <form action="{{ route('asset_keluar.destroy', $item->id) }}" 
                                                      method="POST" class="form-hapus d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm btn-hapus">Hapus</button>
                                                </form>
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data asset keluar</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000
        });
    @endif

    // Hapus konfirmasi
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function() {
            const form = this.closest('.form-hapus');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
