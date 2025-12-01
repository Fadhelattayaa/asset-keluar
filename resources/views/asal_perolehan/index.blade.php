@extends('layouts.app')

@section('title', 'Data Asal Perolehan')

@section('content')

<div class="container mt-4">
    <h3>Data Asal Perolehan</h3>

    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Tombol tambah --}}
        @can('tambah-asal_perolehan')
        <a href="{{ route('asal_perolehan.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Asal Perolehan
        </a>
        @endcan

        {{-- Form pencarian --}}
        <form action="{{ route('asal_perolehan.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="form-control me-2" placeholder="Cari asal perolehan...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('asal_perolehan.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 30px;">No</th>
                        <th style="width: 100px;">Nama Asal Perolehan</th>
                        <th class="text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($asalPerolehans as $asal)
                        <tr>
                            <td>{{ $loop->iteration + ($asalPerolehans->currentPage() - 1) * $asalPerolehans->perPage() }}</td>
                            <td style="width: 100px;">{{ $asal->nama_asal_perolehan }}</td>
                            <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                            
                            {{-- Tombol Detail --}}
                            @can('detail-asal_perolehan')
                            <a href="{{ route('asal_perolehan.show', $asal->id) }}" class="btn btn-info btn-sm">
                                <i class=""></i> Detail
                            </a>
                            @endcan
                            
                            {{-- Tombol Edit --}}
                            @can('edit-asal_perolehan')
                            <a href="{{ route('asal_perolehan.edit', $asal->id) }}" class="btn btn-warning btn-sm">
                                <i class=""></i> Edit
                            </a>
                            @endcan

                            {{-- Tombol Hapus --}}
                            @can('hapus-asal_perolehan')
                            <form action="{{ route('asal_perolehan.destroy', $asal->id) }}" method="POST" class="form-hapus d-inline">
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
                            <td colspan="3" class="text-center">Belum ada data asal perolehan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $asalPerolehans->links() }}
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
                text: "Data asal perolehan ini akan dihapus permanen!",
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
