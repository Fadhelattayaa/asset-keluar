@extends('layouts.app')

@section('title', 'Data Mutasi Aset')

@section('content')
<div class="container-fluid mt-4">
    <h3>Data Mutasi Aset</h3>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        @can('tambah-mutasi_aset')
        <a href="{{ route('mutasi_aset.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Mutasi Aset
        </a>
        @endcan

        <form action="{{ route('mutasi_aset.index') }}" method="GET" class="d-flex">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control me-2"
                   placeholder="Cari no mutasi / kode / nama aset...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('mutasi_aset.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark text-nowrap">
                        <tr>
                            <th>No</th>
                            <th>No Mutasi</th>
                            <th>Jenis Aset</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Lokasi Lama</th>
                            <th>Lokasi Baru</th>
                            <th>Tanggal Mutasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($mutasiAset as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration +
                                   ($mutasiAset->currentPage() - 1) *
                                   $mutasiAset->perPage() }}
                            </td>
                            <td>{{ $item->no_mutasi }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $item->jenis_aset)) }}</td>
                            <td>{{ $item->kode_aset }}</td>
                            <td>{{ $item->nama_aset }}</td>

                            <td class="text-center">{{ $item->lokasi_lama }}</td>
                            <td class="text-center">{{ $item->lokasi_baru }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_mutasi)->translatedFormat('d-m-Y') }}
                            </td>
                            
                            <td class="text-center">
                                @can('detail-mutasi_aset')
                                <a href="{{ route('mutasi_aset.show', $item->id) }}"
                                   class="btn btn-info btn-sm">
                                    Detail
                                </a>
                                @endcan

                                @can('edit-mutasi_aset')
                                <a href="{{ route('mutasi_aset.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                @endcan

                                @can('hapus-mutasi_aset')
                                <form action="{{ route('mutasi_aset.destroy', $item->id) }}"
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
                                Belum ada data mutasi aset
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $mutasiAset->links() }}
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
            text: 'Data mutasi akan dihapus permanen!',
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