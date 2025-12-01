@extends('layouts.app')

@section('title', 'Data Asset')

@section('content')
<div class="container-fluid mt-2"> 
    <h3 class="mt-1 mb-3">Data Asset</h3>

    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Tombol Tambah --}}
        @can('tambah-asset')
            <a href="{{ route('asset.create') }}" class="btn btn-primary">
                <i class="fa fa-plus me-2"></i> Tambah Asset
            </a>
        @endcan

        <div class="d-flex">
            {{-- Tombol Export Excel --}}
            @can('export-asset')
                <a href="{{ route('asset.export', request()->only('search')) }}" class="btn btn-success me-2">
                    <i class="fa fa-file-excel me-1"></i> Export Excel
                </a>
            @endcan

            {{-- Form Pencarian --}}
            <form action="{{ route('asset.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="form-control me-2" placeholder="Cari asset...">
                <button type="submit" class="btn btn-success me-2">Cari</button>
                <a href="{{ route('asset.index') }}" class="btn btn-secondary">Reset</a>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mt-2"> 
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Register</th>
                            <th>Nama Barang</th>
                            <th>Merk/Type</th>
                            <th>Bahan</th>
                            <th>Kondisi</th>
                            <th>Asal Perolehan</th>
                            <th>Keterangan</th>
                            <th>Tanggal Perolehan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assets as $asset)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $asset->barang->kode_barang ?? '-' }}</td>
                                <td>{{ $asset->register }}</td>
                                <td>{{ $asset->barang->nama_barang ?? '-' }}</td>
                                <td>Model: {{ $asset->model_type ?? '-' }} Merek: {{ $asset->merk }}</td>
                                <td>{{ $asset->bahan }}</td>

                                {{-- Kondisi --}}
                                <td class="text-center">
                                    @if($asset->kondisi == 'baik')
                                        <span class="badge bg-success px-3 py-2 text-white">Baik</span>
                                    @elseif($asset->kondisi == 'kurang baik')
                                        <span class="badge bg-warning px-3 py-2 text-dark">Kurang Baik</span>
                                    @elseif($asset->kondisi == 'rusak berat')
                                        <span class="badge bg-danger px-3 py-2 text-white">Rusak Berat</span>
                                    @else
                                        <span class="badge bg-secondary px-3 py-2 text-white">{{ $asset->kondisi ?? '-' }}</span>
                                    @endif
                                </td>

                                <td>{{ $asset->asalPerolehan->nama_asal_perolehan ?? '-' }}</td>

                                {{-- Keterangan --}}
                                <td class="text-center">
                                    @if($asset->keterangan == 'tersedia')
                                        <span class="badge bg-success px-3 py-2 text-white">Tersedia</span>
                                    @elseif($asset->keterangan == 'dihibahkan')
                                        <span class="badge bg-info px-3 py-2 text-dark">Dihibahkan</span>
                                    @elseif($asset->keterangan == 'peminjaman')
                                        <span class="badge bg-warning px-3 py-2 text-dark">Peminjaman</span>
                                    @elseif($asset->keterangan == 'penempatan')
                                        <span class="badge px-3 py-2 text-white" style="background-color:#6f42c1;">Penempatan</span>
                                    @else
                                        <span class="badge bg-dark px-3 py-2 text-white">{{ $asset->keterangan ?? '-' }}</span>
                                    @endif
                                </td>

                                <td class="text-center" style="white-space: nowrap; width: 140px;">
                                    {{ \Carbon\Carbon::parse($asset->tanggal_perolehan)->format('d-m-Y') }}
                                </td>

                                {{-- Aksi --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                        @can('detail-asset')
                                            <a href="{{ route('asset.show', $asset->id) }}" class="btn btn-info btn-sm text-dark">Detail</a>
                                        @endcan
                                        @can('edit-asset')
                                            <a href="{{ route('asset.edit', $asset->id) }}" class="btn btn-warning btn-sm text-dark">Edit</a>
                                        @endcan
                                        @can('hapus-asset')
                                            <form action="{{ route('asset.destroy', $asset->id) }}" method="POST" class="form-hapus d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm btn-hapus">Hapus</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center">Belum ada data asset</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 --}}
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

    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.form-hapus');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data asset ini akan dihapus permanen!",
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
