@extends('layouts.app')

@section('title', 'Data Aset Perabot Kantor')

@section('content')
<div class="container-fluid mt-4">
    <h3>Data Aset Perabot Kantor</h3>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        @can('tambah-aset_perabot_kantor')
        <a href="{{ route('aset_perabot_kantor.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Aset Perabot Kantor
        </a>
        @endcan

        <form action="{{ route('aset_perabot_kantor.index') }}" method="GET" class="d-flex">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control me-2"
                   placeholder="Cari kode / nama / bahan...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('aset_perabot_kantor.index') }}" class="btn btn-secondary">Reset</a>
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
                            <th>Nama Perabot</th>
                            <th>Jenis Perabot</th>
                            <th>Jumlah</th>
                            <th>Asal Perolehan</th>
                            <th>Tanggal Perolehan</th>
                            <th>Kondisi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($asetPerabotKantors as $aset)
                        <tr>
                            <td>
                                {{ $loop->iteration +
                                   ($asetPerabotKantors->currentPage() - 1) *
                                   $asetPerabotKantors->perPage() }}
                            </td>
                            <td>{{ $aset->kode_aset }}</td>
                            <td class="text-center">{{ $aset->nama_perabot }}</td>
                            <td class="text-center">{{ $aset->jenis_perabot ?? '-' }}</td>
                            <td class="text-center">{{ $aset->jumlah }}</td>
                            <td class="text-center">
                                {{ $aset->asalPerolehan->nama_asal_perolehan ?? '-' }}
                            </td>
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
                                @can('detail-aset_perabot_kantor')
                                <a href="{{ route('aset_perabot_kantor.show', $aset->id) }}"
                                   class="btn btn-info btn-sm">
                                    Detail
                                </a>
                                @endcan

                                @can('edit-aset_perabot_kantor')
                                <a href="{{ route('aset_perabot_kantor.edit', $aset->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                @endcan

                                @can('hapus-aset_perabot_kantor')
                                <form action="{{ route('aset_perabot_kantor.destroy', $aset->id) }}"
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
                            <td colspan="8" class="text-center">
                                Belum ada data aset perabot kantor
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $asetPerabotKantors->links() }}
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
            text: 'Data aset perabot kantor akan dihapus permanen!',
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