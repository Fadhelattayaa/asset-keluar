@extends('layouts.app')

@section('title', 'Tambah Asset')

@section('content')
<div class="container mt-2"> 
    <h4 class="mt-1 mb-3 fw-bold">Tambah Asset</h4>

    <div class="card shadow-sm mt-2">
        <div class="card-body">
            <form action="{{ route('asset.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- Register --}}
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Register</label>
                        <input type="text" name="register" class="form-control" value="(Otomatis)" readonly>
                    </div>

                    {{-- Nama Barang --}}
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Nama Barang<span class="text-danger">*</span></label>
                        <select name="barang_id" id="barang_id" class="form-select">
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($barang as $b)
                                <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <small class="text-danger field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Model --}}
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Model<span class="text-danger">*</span></label>
                        <input type="text" name="model_type" class="form-control">
                        @error('model_type')
                            <small class="text-danger field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Merk --}}
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Merk <span class="text-danger">*</span></label>
                        <input type="text" name="merk" class="form-control">
                        @error('merk')
                            <small class="text-danger field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Bahan --}}
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Bahan<span class="text-danger">*</span></label>
                        <input type="text" name="bahan" class="form-control">
                        @error('bahan')
                            <small class="text-danger field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Kondisi --}}
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Kondisi<span class="text-danger">*</span></label>
                        <select name="kondisi" class="form-select">
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="baik">Baik</option>
                            <option value="kurang baik">Kurang Baik</option>
                            <option value="rusak berat">Rusak Berat</option>
                        </select>
                        @error('kondisi')
                            <small class="text-danger field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Asal Perolehan --}}
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Asal Perolehan<span class="text-danger">*</span></label>
                        <select name="asal_perolehan_id" class="form-select">
                            <option value="">-- Pilih Asal Perolehan --</option>
                            @foreach ($asalPerolehan as $ap)
                                <option value="{{ $ap->id }}">{{ $ap->nama_asal_perolehan }}</option>
                            @endforeach
                        </select>
                        @error('asal_perolehan_id')
                            <small class="text-danger field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Keterangan --}}
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" value="tersedia" readonly>
                    </div>

                    {{-- Tanggal Perolehan --}}
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Tanggal Perolehan<span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_perolehan" class="form-control">
                        @error('tanggal_perolehan')
                            <small class="text-danger field-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- Data Kendaraan --}}
                <div id="form-kendaraan" class="border rounded p-3 mt-3" style="display:none;">
                    <h5 class="fw-bold mb-3">Data Kendaraan</h5>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">No. Rangka</label>
                            <input type="text" name="no_rangka" class="form-control">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">No. Mesin</label>
                            <input type="text" name="no_mesin" class="form-control">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">No. Polisi</label>
                            <input type="text" name="no_polisi" class="form-control">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">No. BPKB</label>
                            <input type="text" name="no_bpkb" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('asset.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- Script tampilkan form kendaraan --}}
<script>
    const barangSelect = document.getElementById('barang_id');
    const kendaraanForm = document.getElementById('form-kendaraan');

    function toggleKendaraanForm() {
        const text = barangSelect.options[barangSelect.selectedIndex]?.text.toLowerCase() || '';
        kendaraanForm.style.display =
            (text.includes('mobil') || text.includes('motor')) ? 'block' : 'none';
    }

    barangSelect.addEventListener('change', toggleKendaraanForm);
    document.addEventListener('DOMContentLoaded', toggleKendaraanForm);
</script>

{{-- Script: sembunyikan error saat mengetik --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('input, select, textarea').forEach(field => {

        field.addEventListener('input', function () {
            hideError(field);
        });

        field.addEventListener('change', function () {
            hideError(field);
        });
    });

    function hideError(field) {
        // hanya hilangkan error jika user benar-benar melakukan input setelah reload
        if (field.value !== "" && field.value !== null) {
            let wrapper = field.closest('.mb-2');
            if (!wrapper) return;

            let errorEl = wrapper.querySelector('.field-error');
            if (errorEl) {
                errorEl.style.display = 'none';
            }
        }
    }

});
</script>


@endsection
