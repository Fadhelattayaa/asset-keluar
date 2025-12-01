@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="container mt-4">
    <h4>Tambah Barang</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('barang.store') }}" method="POST">
                @csrf

                {{-- Kode Barang --}}
                <div class="mb-3">
                    <label class="form-label">Kode Barang<span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        name="kode_barang" 
                        class="form-control">
                    @error('kode_barang')
                        <small class="text-danger field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Nama Barang --}}
                <div class="mb-3">
                    <label class="form-label">Nama Barang<span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        name="nama_barang" 
                        class="form-control">
                    @error('nama_barang')
                        <small class="text-danger field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script: sembunyikan error hanya saat user mengetik --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('input, select, textarea').forEach(field => {

        field.addEventListener('input', function() {
            hideError(field);
        });

        field.addEventListener('change', function() {
            hideError(field);
        });
    });

    function hideError(field) {
        let wrapper = field.closest('.mb-3');
        if (!wrapper) return;

        let err = wrapper.querySelector('.field-error');
        if (err && field.value.trim() !== "") {
            err.style.display = 'none';
        }
    }

});
</script>

@endsection
