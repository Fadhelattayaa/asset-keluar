@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
<div class="container mt-4">
    <h4>Edit Role</h4>
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Role</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Permission</label>
                    <div class="row">
                        {{-- === Asset === --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">📦 Asset</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'asset') && !Str::contains($p->name, 'asset_keluar')) as $permission)
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        id="perm_{{ $permission->id }}"
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        {{-- === Asset Keluar === --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">🚚 Asset Keluar</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'asset_keluar')) as $permission)
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        id="perm_{{ $permission->id }}"
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        {{-- === Barang === --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">🧾 Barang</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'barang')) as $permission)
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        id="perm_{{ $permission->id }}"
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        {{-- === Asal Perolehan === --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">🏷️ Asal Perolehan</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'asal_perolehan')) as $permission)
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        id="perm_{{ $permission->id }}"
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        {{-- === Peminjam === --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">👤 Peminjam</h6>
                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, 'peminjam')) as $permission)
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        id="perm_{{ $permission->id }}"
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        {{-- === User === --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">👤 User</h6>
                            @foreach ($permissions->filter(fn($p) =>
                                Str::contains($p->name, 'user') &&
                                !Str::contains($p->name, 'role') &&
                                !Str::contains($p->name, 'asal_perolehan')
                            ) as $permission)
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        id="perm_{{ $permission->id }}"
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        {{-- === Role === --}}
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">🧩 Role</h6>
                            @foreach ($permissions->filter(fn($p) =>
                                Str::contains($p->name, 'role') &&
                                !Str::contains($p->name, 'asal_perolehan')
                            ) as $permission)
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        id="perm_{{ $permission->id }}"
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
