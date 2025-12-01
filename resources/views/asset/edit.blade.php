@extends('layouts.app')

@section('title', 'Edit Asset')

@section('content')
<div class="container mt-4">
    <h4>Edit Asset</h4>
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('asset.update', $asset->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Register --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Register</label>
                        <input type="text" name="register" class="form-control" value="{{ $asset->register }}" readonly>
                    </div>

                    {{-- Nama Barang --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Barang</label>
                        <select name="barang_id" id="barang_id" class="form-select" required>
                            @foreach ($barang as $b)
                                <option value="{{ $b->id }}" {{ $b->id == $asset->barang_id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Model --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Model</label>
                        <input type="text" name="model_type" value="{{ $asset->model_type }}" class="form-control">
                    </div>

                    {{-- Merk --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Merk</label>
                        <input type="text" name="merk" value="{{ $asset->merk }}" class="form-control">
                    </div>

                    {{-- Bahan --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bahan</label>
                        <input type="text" name="bahan" value="{{ $asset->bahan }}" class="form-control">
                    </div>

                    {{-- Kondisi --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select" required>
                            <option value="baik" {{ $asset->kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="kurang baik" {{ $asset->kondisi == 'kurang baik' ? 'selected' : '' }}>Kurang Baik</option>
                            <option value="rusak berat" {{ $asset->kondisi == 'rusak berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                    </div>

                    {{-- Asal Perolehan --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Asal Perolehan</label>
                        <select name="asal_perolehan_id" class="form-select" required>
                            @foreach ($asalPerolehan as $ap)
                                <option value="{{ $ap->id }}" {{ $ap->id == $asset->asal_perolehan_id ? 'selected' : '' }}>
                                    {{ $ap->nama_asal_perolehan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Keterangan --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Keterangan</label>
                        <select name="keterangan" class="form-select" required>
                            <option value="tersedia" {{ $asset->keterangan == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="dihibahkan" {{ $asset->keterangan == 'dihibahkan' ? 'selected' : '' }}>Dihibahkan</option>
                            <option value="peminjaman" {{ $asset->keterangan == 'peminjaman' ? 'selected' : '' }}>Peminjaman</option>
                            <option value="penempatan" {{ $asset->keterangan == 'penempatan' ? 'selected' : '' }}>Penempatan</option>
                        </select>
                    </div>

                    {{-- Tanggal Perolehan --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Perolehan</label>
                        <input type="date" name="tanggal_perolehan" value="{{ $asset->tanggal_perolehan }}" class="form-control" required>
                    </div>
                </div>

                {{-- Form Kendaraan --}}
                <div id="form-kendaraan" class="border rounded p-3 mt-4" style="display: none;">
                    <h5>Data Kendaraan</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Rangka</label>
                            <input type="text" name="no_rangka" value="{{ $asset->no_rangka }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Mesin</label>
                            <input type="text" name="no_mesin" value="{{ $asset->no_mesin }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Polisi</label>
                            <input type="text" name="no_polisi" value="{{ $asset->no_polisi }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. BPKB</label>
                            <input type="text" name="no_bpkb" value="{{ $asset->no_bpkb }}" class="form-control">
                        </div>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mb-3">
                    <a href="{{ route('asset.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- Script tampilkan form kendaraan --}}
<script>
    const barangSelect = document.getElementById('barang_id');
    const kendaraanForm = document.getElementById('form-kendaraan');

    function toggleFormKendaraan() {
        const selectedText = barangSelect.options[barangSelect.selectedIndex].text.toLowerCase();
        if (selectedText.includes('motor') || selectedText.includes('mobil')) {
            kendaraanForm.style.display = 'block';
        } else {
            kendaraanForm.style.display = 'none';
        }
    }

    window.addEventListener('load', toggleFormKendaraan);
    barangSelect.addEventListener('change', toggleFormKendaraan);
</script>
@endsection
