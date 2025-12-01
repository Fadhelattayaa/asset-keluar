@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="container mt-4">
    <h4>Edit Barang</h4>
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Barang</label>
                    <input 
                        type="text" 
                        name="kode_barang" 
                        class="form-control" 
                        value="{{ old('kode_barang', $barang->kode_barang) }}" 
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input 
                        type="text" 
                        name="nama_barang" 
                        class="form-control" 
                        value="{{ old('nama_barang', $barang->nama_barang) }}" 
                        required>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
