@extends('layouts.app')

@section('title', 'Data Aset Elektronik')

@section('content')
<div class="container-fluid mt-4">
    <h3>Data Aset Elektronik</h3>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        @can('tambah-aset_elektronik')
        <a href="{{ route('aset_elektronik.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Aset Elektronik
        </a>
        @endcan

        <form action="{{ route('aset_elektronik.index') }}" method="GET" class="d-flex">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control me-2"
                   placeholder="Cari kode / nama / merek / no seri...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('aset_elektronik.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark text-nowrap">
                        <tr>
                            <th>No</th>
                            <th>Kode Aset</th>
                            <th>Nama Elektronik</th>
                            <th>Merek</th>
                            <th>No Seri</th>
                            <th>Asal Perolehan</th>
                            <th>Tanggal Perolehan</th>
                            <th>Kondisi</th>

                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($asetElektroniks as $aset)
                        <tr>
                            <td>
                                {{ $loop->iteration +
                                   ($asetElektroniks->currentPage() - 1) *
                                   $asetElektroniks->perPage() }}
                            </td>
                            <td>{{ $aset->kode_aset }}</td>
                            <td class="text-center">{{ $aset->nama_elektronik }}</td>
                            <td>{{ $aset->merek ?? '-' }}</td>
                            <td>{{ $aset->nomor_seri ?? '-' }}</td>
                            <td class="text-center">{{ $aset->asalPerolehan->nama_asal_perolehan ?? '-' }}</td>
                            <td class="text-center">
                                {{ $aset->tanggal_perolehan
                                    ? \Carbon\Carbon::parse($aset->tanggal_perolehan)->format('d-m-Y')
                                    : '-' }}
                            </td>
                            <td>
                                <span class="badge
                                    {{ $aset->kondisi == 'Baik' ? 'bg-success text-white' :
                                       ($aset->kondisi == 'Kurang baik' ? 'bg-warning text-dark' : 'bg-danger text-white') }}">
                                    {{ $aset->kondisi }}
                                </span>
                            </td>

                            <td class="text-center">

                                @can('detail-aset_elektronik')
                                <a href="{{ route('aset_elektronik.show', $aset->id) }}"
                                   class="btn btn-info btn-sm">
                                    Detail
                                </a>
                                @endcan

                                @can('edit-aset_elektronik')
                                <a href="{{ route('aset_elektronik.edit', $aset->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                @endcan

                                @can('hapus-aset_elektronik')
                                <form action="{{ route('aset_elektronik.destroy', $aset->id) }}"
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
                                Belum ada data aset elektronik
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $asetElektroniks->links() }}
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
            text: 'Data aset elektronik akan dihapus permanen!',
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
