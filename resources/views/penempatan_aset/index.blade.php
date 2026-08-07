@extends('layouts.app')

@section('title', 'Data Penempatan Aset')

@section('content')
<div class="container-fluid mt-4">
    <h3>Data Penempatan Aset</h3>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        @can('tambah-penempatan_aset')
        <a href="{{ route('penempatan_aset.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Penempatan Aset
        </a>
        @endcan

        <form action="{{ route('penempatan_aset.index') }}" method="GET" class="d-flex">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control me-2"
                   placeholder="Cari no penempatan / kode / nama aset...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('penempatan_aset.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark text-nowrap">
                        <tr>
                            <th>No</th>
                            <th>No Penempatan</th>
                            <th>Jenis Aset</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Lokasi</th>
                            <th>Tanggal Penempatan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($penempatanAset as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration +
                                   ($penempatanAset->currentPage() - 1) *
                                   $penempatanAset->perPage() }}
                            </td>
                            <td>{{ $item->no_penempatan }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $item->jenis_aset)) }}</td>
                            <td>{{ $item->kode_aset }}</td>
                            <td>{{ $item->nama_aset }}</td>
                            <td class="text-center">{{ $item->lokasi }}</td>

                            
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_penempatan)->translatedFormat('d-m-Y') }}
                            </td>

                            <td class="text-center">
                                @can('detail-penempatan_aset')
                                <a href="{{ route('penempatan_aset.show', $item->id) }}"
                                   class="btn btn-info btn-sm">
                                    Detail
                                </a>
                                @endcan

                                @can('edit-penempatan_aset')
                                <a href="{{ route('penempatan_aset.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                @endcan

                                @can('hapus-penempatan_aset')
                                <form action="{{ route('penempatan_aset.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline form-hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            class="btn btn-danger btn-sm btn-hapus">
                                        Hapus
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada data penempatan aset
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $penempatanAset->links() }}
            </div>

        </div>
    </div>
</div>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.btn-hapus').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data penempatan akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endsection