@extends('layouts.app')

@section('title', 'Tambah Aset Kendaraan')

@section('content')
<div class="container mt-4">
    <h4>Tambah Aset Kendaraan</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('aset_kendaraan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    {{-- ================= KIRI ================= --}}
                    <div class="col-md-6">
                        {{-- Kode Aset --}}
                        <div class="mb-3">
                            <label class="form-label">Kode Aset</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $kodeAset }}"
                                   disabled>
                        </div>

                        {{-- Jenis Kendaraan --}}
                        <div class="mb-3">
                            <label class="form-label">Jenis Kendaraan <span class="text-danger">*</span></label>
                            <select name="jenis_kendaraan" class="form-select">
                                <option value="">-- Pilih Jenis Kendaraan --</option>
                                <option value="Motor" {{ old('jenis_kendaraan')=='Motor'?'selected':'' }}>Motor</option>
                                <option value="Mobil" {{ old('jenis_kendaraan')=='Mobil'?'selected':'' }}>Mobil</option>
                            </select>
                            @error('jenis_kendaraan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Nama Kendaraan --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Kendaraan <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kendaraan" class="form-control" value="{{ old('nama_kendaraan') }}">
                            @error('nama_kendaraan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Merek --}}
                        <div class="mb-3">
                            <label class="form-label">Merek</label>
                            <input type="text" name="merek" class="form-control" value="{{ old('merek') }}">
                        </div>

                        {{-- Tanggal Perolehan --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Perolehan</label>
                            <input type="date" name="tanggal_perolehan" class="form-control" value="{{ old('tanggal_perolehan') }}">
                        </div>

                        {{-- Asal Perolehan --}}
                        <div class="mb-3">
                            <label class="form-label">Asal Perolehan <span class="text-danger">*</span></label>
                            <select name="asal_perolehan_id" class="form-select">
                                <option value="">-- Pilih Asal Perolehan --</option>
                                @foreach ($asalPerolehans as $asal)
                                    <option value="{{ $asal->id }}" {{ old('asal_perolehan_id')==$asal->id?'selected':'' }}>
                                        {{ $asal->nama_asal_perolehan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('asal_perolehan_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Nomor Polisi --}}
                        <div class="mb-3">
                            <label class="form-label">Nomor Polisi <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_polisi" class="form-control" value="{{ old('nomor_polisi') }}">
                            @error('nomor_polisi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        
                    </div>

                    {{-- ================= KANAN ================= --}}
                    <div class="col-md-6">

                        {{-- Nomor Rangka --}}
                        <div class="mb-3">
                            <label class="form-label">Nomor Rangka</label>
                            <input type="text" name="nomor_rangka" class="form-control" value="{{ old('nomor_rangka') }}">
                        </div>

                        {{-- Nomor Mesin --}}
                        <div class="mb-3">
                            <label class="form-label">Nomor Mesin</label>
                            <input type="text" name="nomor_mesin" class="form-control" value="{{ old('nomor_mesin') }}">
                        </div>

                        {{-- Nomor BPKB --}}
                        <div class="mb-3">
                            <label class="form-label">Nomor BPKB</label>
                            <input type="text" name="nomor_bpkb" class="form-control" value="{{ old('nomor_bpkb') }}">
                        </div>

                        {{-- Kondisi --}}
                        <div class="mb-3">
                            <label class="form-label">Kondisi <span class="text-danger">*</span></label>
                            <select name="kondisi" class="form-select">
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Baik" {{ old('kondisi')=='Baik'?'selected':'' }}>Baik</option>
                                <option value="Kurang baik" {{ old('kondisi')=='Kurang baik'?'selected':'' }}>Kurang Baik</option>
                                <option value="Rusak berat" {{ old('kondisi')=='Rusak berat'?'selected':'' }}>Rusak Berat</option>
                            </select>
                            @error('kondisi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Keterangan --}}
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
                        </div>

                        {{-- Foto Kendaraan --}}
                        <div class="mb-3">
                            <label class="form-label">Foto Kendaraan</label>

                            <input type="file"
                                   name="foto"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png"
                                   onchange="previewFoto(event)">

                            @error('foto')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            <div class="mt-2">
                                <img id="preview-foto"
                                     src="#"
                                     alt="Preview Foto"
                                     class="img-thumbnail"
                                     style="max-width:200px; display:none;">
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('aset_kendaraan.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fields = document.querySelectorAll('input, select, textarea');

    fields.forEach(field => {
        function hideError() {
            let nextEl = field.nextElementSibling;

            if (nextEl && nextEl.classList.contains('text-danger')) {
                nextEl.style.display = 'none';
            }
        }

        field.addEventListener('input', hideError);
        field.addEventListener('change', hideError);
    });
});

function previewFoto(event)
{
    const preview = document.getElementById('preview-foto');

    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}
</script>
@endsection