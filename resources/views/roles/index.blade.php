@extends('layouts.app')

@section('title', 'Daftar Role')

@section('content')

<div class="container mt-4">
    <h3>Daftar Role</h3>

    <div class="d-flex justify-content-between align-items-center mb-3">
        
        @can('tambah-role')
        <a href="{{ route('roles.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Tambah Role
        </a>
        @endcan
        
        <form action="{{ route('roles.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control me-2" placeholder="Cari role...">
            <button type="submit" class="btn btn-success me-2">Cari</button>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width:60px;">No</th>
                        <th style="width:180px;">Nama Role</th>
                        <th>Ringkasan Permission</th>
                        <th class="text-center" style="width:260px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        @php
                            $grouped = $role->permissions->groupBy(function ($p) {
                                return explode('-', $p->name)[1] ?? 'lainnya';
                            });
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $role->name }}</td>

                            {{-- RINGKASAN PERMISSION --}}
                            <td>
                                {{ $grouped->count() }} Modul • {{ $role->permissions->count() }} Permission
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    @can('lihat-role')
                                    <a href="{{ route('roles.show', $role->id) }}"
                                       class="btn btn-info btn-sm">
                                        Detail
                                    </a>
                                    @endcan

                                    @can('edit-role')
                                    <a href="{{ route('roles.edit', $role->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    @endcan

                                    @can('hapus-role')
                                    <form action="{{ route('roles.destroy', $role->id) }}"
                                          method="POST"
                                          class="form-hapus d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="btn btn-danger btn-sm btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                    @endcan

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada role</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000
        });
    @endif

    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.form-hapus');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Role ini akan dihapus permanen!",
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
