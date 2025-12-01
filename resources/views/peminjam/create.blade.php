@extends('layouts.app')

@section('title', 'Tambah Peminjam')

@section('content')
<div class="container mt-4">
    <h4>Tambah Peminjam</h4>
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('peminjam.store') }}" method="POST" novalidate>
                @csrf

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label">Nama<span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
                    @error('nama')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Kontak --}}
                <div class="mb-3">
                    <label class="form-label">Kontak<span class="text-danger">*</span></label>
                    <input type="text" name="kontak" class="form-control" value="{{ old('kontak') }}">
                    @error('kontak')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Jenis Peminjam --}}
                <div class="mb-3">
                    <label class="form-label">Jenis Peminjam<span class="text-danger">*</span></label>
                    <select name="jenis_peminjam" class="form-select" required>
                        <option value="">-- Pilih Jenis Peminjam /Penerima --</option>
                        <option value="Instansi" {{ old('jenis_peminjam') == 'Instansi' ? 'selected' : '' }}>Instansi</option>
                        <option value="Perorangan" {{ old('jenis_peminjam') == 'Perorangan' ? 'selected' : '' }}>Perorangan</option>
                    </select>
                    @error('jenis_peminjam')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Instansi --}}
                <div class="mb-3">
                    <label class="form-label">Instansi</label>
                    <input type="text" name="instansi" class="form-control" value="{{ old('instansi') }}">
                </div>

                {{-- Alamat --}}
                <div class="mb-3">
                    <label class="form-label">Alamat<span class="text-danger">*</span></label>
                    <textarea name="alamat" class="form-control">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script agar pesan error hilang saat user mengetik --}}
<script>
document.querySelectorAll("input, textarea, select").forEach(function(field) {
    field.addEventListener("input", function() {
        let err = this.parentElement.querySelector("small.text-danger");
        if (err) err.remove();
    });
});
</script>

@endsection
