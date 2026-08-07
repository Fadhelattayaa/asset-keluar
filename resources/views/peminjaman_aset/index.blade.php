@extends('layouts.app')

@section('title', 'Data Peminjaman Aset')

@section('content')
<div class="container-fluid mt-4">
    <h3>Data Peminjaman Aset</h3>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        @can('tambah-peminjaman_aset')
        <a href="{{ route('peminjaman_aset.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Peminjaman Aset
        </a>
        @endcan

        <form action="{{ route('peminjaman_aset.index') }}" method="GET" class="d-flex">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control me-2"
                   placeholder="Cari no peminjaman / kode / nama aset...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('peminjaman_aset.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark text-nowrap">
                        <tr>
                            <th>No</th>
                            <th>No Peminjaman</th>
                            <th>Jenis Aset</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            @hasanyrole('Admin')
                            <th>Peminjam</th>
                            @endhasanyrole
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($peminjamanAset as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration +
                                   ($peminjamanAset->currentPage() - 1) *
                                   $peminjamanAset->perPage() }}
                            </td>

                            <td>{{ $item->no_peminjaman }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $item->jenis_aset)) }}</td>
                            <td>{{ $item->kode_aset }}</td>
                            <td>{{ $item->nama_aset }}</td>

                            {{-- Peminjam --}}
                           @hasanyrole('Superadmin|Admin')
                            <td>
                                {{ $item->user->username ?? '-' }}
                            </td>
                            @endhasanyrole

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $item->tanggal_kembali
                                    ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="badge
                                    @if($item->status == 'Menunggu')
                                        bg-warning text-dark
                                    @elseif($item->status == 'Disetujui')
                                        bg-success
                                    @elseif($item->status == 'Ditolak')
                                        bg-danger
                                    @elseif($item->status == 'Selesai')
                                        bg-info
                                    @endif">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td class="text-center">

                            @can('detail-peminjaman_aset')
                            <a href="{{ route('peminjaman_aset.show', $item->id) }}"
                                class="btn btn-info btn-sm">
                                Detail
                            </a>
                            @endcan
                        
                            {{-- APPROVE --}}
                            @can('approve-peminjaman_aset')
                                @if($item->status == 'Menunggu')
                                    <form action="{{ route('peminjaman_aset.approve', $item->id) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PUT')
                                    
                                        <button type="submit"
                                            class="btn btn-success btn-sm">
                                            Setujui
                                        </button>
                                    </form>
                                @endif
                            @endcan
                                
                            {{-- REJECT --}}
                            @can('reject-peminjaman_aset')
                                @if($item->status == 'Menunggu')
                                    <form action="{{ route('peminjaman_aset.reject', $item->id) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PUT')
                                    
                                        <button type="submit"
                                            class="btn btn-danger btn-sm">
                                            Tolak
                                        </button>
                                    </form>
                                @endif
                            @endcan
                                
                            {{-- SELESAI --}}
                            @can('approve-peminjaman_aset')
                                @if($item->status == 'Disetujui')
                                    <form action="{{ route('peminjaman_aset.selesai', $item->id) }}"
                                        method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PUT')
                                    
                                        <button type="submit"
                                            class="btn btn-secondary btn-sm">
                                            Selesai
                                        </button>
                                    </form>
                                @endif
                            @endcan
                                
                            @can('edit-peminjaman_aset')
                                @if($item->status == 'Menunggu')
                                    <a href="{{ route('peminjaman_aset.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                @endif
                            @endcan
                        
                            @can('hapus-peminjaman_aset')
                            <form action="{{ route('peminjaman_aset.destroy', $item->id) }}"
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
                            <td colspan="11" class="text-center">
                                Belum ada data peminjaman aset
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $peminjamanAset->links() }}
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.btn-hapus').forEach(btn => {
    btn.addEventListener('click', function () {

        const form = this.closest('form');

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data peminjaman akan dihapus permanen!',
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