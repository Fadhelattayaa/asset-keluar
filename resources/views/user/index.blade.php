@extends('layouts.app')

@section('title', 'Data User')

@section('content')

<div class="container mt-4">
    <h3>Data User</h3>

    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Tombol tambah --}}
        @can('tambah-user')
        <a href="{{ route('user.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah User
        </a>
        @endcan

        {{-- Form pencarian --}}
        <form action="{{ route('user.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="form-control me-2" placeholder="Cari username...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Username</th>
                        <th>Nama Depan</th>
                        <th>Nama Belakang</th>
                        <th>Role</th>
                        <th class="text-center" style="width: 230px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td>
                                @php
                                    $uname = $user->username;
                                    $len = strlen($uname);

                                    if ($len > 2) {
                                        // Tampilkan 2 huruf pertama, sisanya bintang
                                        $display = substr($uname, 0, 2) . str_repeat('*', $len - 2);
                                    } else {
                                        // Kalau cuma 1–2 huruf, tampilkan apa adanya
                                        $display = $uname;
                                    }
                                @endphp
                                {{ $display }}
                            </td>
                            <td>{{ $user->nama_depan }}</td>
                            <td>{{ $user->nama_belakang }}</td>
                            <td>
                                @foreach($user->getRoleNames() as $role)
                                    <span class="badge bg-primary">{{ $role }}</span>
                                @endforeach
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    
                                    {{-- Tombol Detail --}}
                                    @can('detail-user')
                                    <a href="{{ route('user.show', $user->id) }}" class="btn btn-info btn-sm">
                                       <i class=""></i> Detail
                                    </a>
                                    @endcan
                                   
                                    {{-- Tombol Edit --}}
                                    @can('edit-user')
                                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm">
                                        <i class=""></i> Edit
                                    </a>
                                    @endcan

                                    {{-- Tombol Hapus --}}
                                    @can('hapus-user')
                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="form-hapus d-inline">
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
                            <td colspan="6" class="text-center">Belum ada data user</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Notifikasi sukses (setelah tambah/edit/hapus)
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
                text: "User ini akan dihapus permanen!",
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
