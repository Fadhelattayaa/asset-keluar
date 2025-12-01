@extends('layouts.app')

@section('title', 'Edit Peminjam')

@section('content')
<div class="container mt-4">
    <h4>Edit Peminjam</h4>
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('peminjam.update', $peminjam->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $peminjam->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kontak</label>
                    <input type="text" name="kontak" class="form-control" value="{{ old('kontak', $peminjam->kontak) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Peminjam / Penerima</label>
                    <select name="jenis_peminjam" id="jenis_peminjam" class="form-select" required>
                        <option value="">-- Pilih Jenis Peminjam / Penerima --</option>
                        <option value="Instansi" {{ old('jenis_peminjam', $peminjam->jenis_peminjam) == 'Instansi' ? 'selected' : '' }}>Instansi</option>
                        <option value="Perorangan" {{ old('jenis_peminjam', $peminjam->jenis_peminjam) == 'Perorangan' ? 'selected' : '' }}>Perorangan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Instansi</label>
                    <input type="text" name="instansi" class="form-control" value="{{ old('instansi', $peminjam->instansi) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control"  required>{{ old('alamat', $peminjam->alamat) }}</textarea>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <a href="{{ route('peminjam.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
