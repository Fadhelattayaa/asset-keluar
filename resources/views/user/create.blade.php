@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="container mt-4">
    <h4>Tambah User</h4>
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('user.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username<span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" value="{{ old('username') }}">
                    @error('username')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Depan<span class="text-danger">*</span></label>
                    <input type="text" name="nama_depan" class="form-control" value="{{ old('nama_depan') }}">
                    @error('nama_depan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Belakang<span class="text-danger">*</span></label>
                    <input type="text" name="nama_belakang" class="form-control" value="{{ old('nama_belakang') }}">
                    @error('nama_belakang')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Role<span class="text-danger">*</span></label>
                    <select name="role" class="form-control">
                        <option value="">-- Pilih Role --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password<span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script supaya pesan error hilang ketika user mengetik --}}
<script>
document.querySelectorAll("input, textarea, select").forEach(function(field) {
    field.addEventListener("input", function() {
        let err = this.parentElement.querySelector("small.text-danger");
        if (err) err.remove();
    });
});
</script>

@endsection
