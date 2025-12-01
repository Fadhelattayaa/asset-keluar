@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')

<div class="container mt-4">
    <h3>Data Barang</h3>

    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Tombol tambah (hanya muncul jika punya izin tambah-barang) --}}
        @can('tambah-barang')
        <a href="{{ route('barang.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Barang
        </a>
        @endcan

        {{-- Form pencarian --}}
        <form action="{{ route('barang.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="form-control me-2" placeholder="Cari barang...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 30px;">No</th>
                        <th style="width: 100px;">Kode Barang</th>
                        <th style="width: 200px;">Nama Barang</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                        <tr>
                            <td>{{ $loop->iteration + ($barangs->currentPage() - 1) * $barangs->perPage() }}</td>
                            <td>{{ $barang->kode_barang }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    
                                    {{-- Tombol Detail --}}
                                    @can('detail-barang')
                                    <a href="{{ route('barang.show', $barang->id) }}" class="btn btn-info btn-sm">
                                        <i class=""></i> Detail
                                    </a>
                                    @endcan

                                    {{-- Tombol Edit --}}
                                    @can('edit-barang')
                                    <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm text-dark">
                                        <i class=""></i> Edit
                                    </a>
                                    @endcan

                                    {{-- Tombol Hapus --}}
                                    @can('hapus-barang')
                                    <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="form-hapus d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm btn-hapus">
                                            <i class=""></i> Hapus
                                        </button>
                                    </form>
                                    @endcan

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data barang</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $barangs->links() }}
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Notifikasi sukses
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000
        });
    @endif

    // Konfirmasi hapus data
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.form-hapus');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data barang ini akan dihapus permanen!",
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
