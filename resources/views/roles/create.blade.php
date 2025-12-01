@extends('layouts.app')

@section('title', 'Tambah Role')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Tambah Role Baru</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

                {{-- Nama Role --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Role<span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control"
                        value="{{ old('name') }}" placeholder="Contoh: Penjaga">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Permission --}}
                <div class="mb-3">
                    <label class="form-label">Pilih Permission</label>
                    <div class="row">

                        {{-- Asset --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">📦 Asset</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'asset') && !Str::contains($p->name, 'asset_keluar')) as $permission)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="perm_{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        {{-- Asset Keluar --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">🚚 Asset Keluar</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'asset_keluar')) as $permission)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="perm_{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        {{-- Barang --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">🧾 Barang</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'barang')) as $permission)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="perm_{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        {{-- Asal Perolehan --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">🏷️ Asal Perolehan</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'asal_perolehan')) as $permission)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="perm_{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        {{-- Peminjam --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">👤 Peminjam</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'peminjam')) as $permission)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="perm_{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        {{-- User --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">👥 User</h6>
                            @foreach ($permissions->filter(fn($p) =>
                                Str::contains($p->name, 'user') &&
                                !Str::contains($p->name, 'role') &&
                                !Str::contains($p->name, 'asal_perolehan')
                            ) as $permission)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="perm_{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        {{-- Role --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">🧩 Role</h6>
                            @foreach ($permissions->filter(fn($p) =>
                                Str::contains($p->name, 'role') &&
                                !Str::contains($p->name, 'asal_perolehan')
                            ) as $permission)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                        value="{{ $permission->name }}" id="perm_{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script supaya pesan error hilang otomatis saat mengetik --}}
<script>
document.querySelectorAll("input, textarea, select").forEach(function(field) {
    field.addEventListener("input", function() {
        let err = this.parentElement.querySelector("small.text-danger");
        if (err) err.remove();
    });
});
</script>

@endsection
