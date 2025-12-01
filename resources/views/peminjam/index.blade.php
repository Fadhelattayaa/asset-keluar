@extends('layouts.app')

@section('title', 'Data Peminjam')

@section('content')

<div class="container mt-4">
    <h3>Data Peminjam / Penerima</h3>

    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Tombol tambah --}}
        @can('tambah-peminjam')
        <a href="{{ route('peminjam.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Peminjam / Penerima
        </a>
        @endcan

        {{-- Form pencarian --}}
        <form action="{{ route('peminjam.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="form-control me-2" placeholder="Cari nama peminjam / Penerima...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Jenis Peminjam / Penerima</th>
                        <th>Instansi</th>
                        <th>Alamat</th>
                        <th class="text-center" style="width: 230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjams as $peminjam)
                        <tr>
                            <td>{{ $peminjams->firstItem() + $loop->index }}</td>
                            <td>{{ $peminjam->nama }}</td>
                            <td>{{ $peminjam->kontak }}</td>
                            <td>{{ $peminjam->jenis_peminjam }}</td> 
                            <td>{{ $peminjam->instansi ?? 'Tidak ada instansi' }}</td>
                            <td>{{ $peminjam->alamat }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- Tombol Detail --}}
                                    @can('detail-peminjam')
                                    <a href="{{ route('peminjam.show', $peminjam->id) }}" class="btn btn-info btn-sm">
                                        <i class=""></i> Detail
                                    </a>
                                    @endcan

                                    {{-- Tombol Edit --}}
                                    @can('edit-peminjam')
                                    <a href="{{ route('peminjam.edit', $peminjam->id) }}" class="btn btn-warning btn-sm">
                                        <i class=""></i> Edit
                                    </a>
                                    @endcan

                                    {{-- Tombol Hapus --}}
                                    @can('hapus-peminjam')
                                    <form action="{{ route('peminjam.destroy', $peminjam->id) }}" method="POST" class="form-hapus d-inline">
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
                            <td colspan="8" class="text-center">Belum ada data peminjam</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $peminjams->links() }}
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
                text: "Data peminjam ini akan dihapus permanen!",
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
