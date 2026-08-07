@extends('layouts.app')

@section('title', 'Data Penghapusan Aset')

@section('content')
<div class="container-fluid mt-4">
    <h3>Data Penghapusan Aset</h3>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        @can('tambah-penghapusan_aset')
        <a href="{{ route('penghapusan_aset.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Penghapusan Aset
        </a>
        @endcan

        <form action="{{ route('penghapusan_aset.index') }}" method="GET" class="d-flex">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control me-2"
                   placeholder="Cari no penghapusan / kode / nama aset...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('penghapusan_aset.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark text-nowrap">
                        <tr>
                            <th>No</th>
                            <th>No Penghapusan</th>
                            <th>Jenis Aset</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Tanggal Penghapusan</th>
                            <th>Metode</th>
                            <th>Alasan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($penghapusanAset as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration +
                                   ($penghapusanAset->currentPage() - 1) *
                                   $penghapusanAset->perPage() }}
                            </td>
                            <td>{{ $item->no_penghapusan }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $item->jenis_aset)) }}</td>
                            <td>{{ $item->kode_aset }}</td>
                            <td>{{ $item->nama_aset }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_penghapusan)->translatedFormat('d-m-Y') }}
                            </td>

                            <td>{{ ucfirst($item->metode_penghapusan) }}</td>
                            <td>{{ $item->alasan_penghapusan }}</td>

                            <td class="text-center">
                                @can('detail-penghapusan_aset')
                                <a href="{{ route('penghapusan_aset.show', $item->id) }}"
                                   class="btn btn-info btn-sm">
                                    Detail
                                </a>
                                @endcan

                                @can('edit-penghapusan_aset')
                                <a href="{{ route('penghapusan_aset.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                @endcan

                                @can('hapus-penghapusan_aset')
                                <form action="{{ route('penghapusan_aset.destroy', $item->id) }}"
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
                            <td colspan="10" class="text-center">
                                Belum ada data penghapusan aset
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $penghapusanAset->links() }}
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
            text: 'Data penghapusan akan dihapus permanen!',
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