@extends('layouts.app')

@section('title', 'Tambah Aset Elektronik')

@section('content')
<div class="container mt-4">
    <h4>Tambah Aset Elektronik</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('aset_elektronik.store') }}" method="POST" enctype="multipart/form-data">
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

                        {{-- Nama Elektronik --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Elektronik <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="nama_elektronik"
                                   class="form-control"
                                   value="{{ old('nama_elektronik') }}">

                            @error('nama_elektronik')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Merek --}}
                        <div class="mb-3">
                            <label class="form-label">Merek</label>
                            <input type="text"
                                   name="merek"
                                   class="form-control"
                                   value="{{ old('merek') }}">
                        </div>

                        {{-- Nomor Seri --}}
                        <div class="mb-3">
                            <label class="form-label">Nomor Seri</label>
                            <input type="text"
                                   name="nomor_seri"
                                   class="form-control"
                                   value="{{ old('nomor_seri') }}">
                        </div>

                        {{-- Tanggal Perolehan --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Perolehan</label>
                            <input type="date"
                                   name="tanggal_perolehan"
                                   class="form-control"
                                   value="{{ old('tanggal_perolehan') }}">
                        </div>

                    </div>

                    {{-- ================= KANAN ================= --}}
                    <div class="col-md-6">

                        {{-- Asal Perolehan --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Asal Perolehan <span class="text-danger">*</span>
                            </label>

                            <select name="asal_perolehan_id" class="form-select">
                                <option value="">-- Pilih Asal Perolehan --</option>

                                @foreach ($asalPerolehans as $asal)
                                    <option value="{{ $asal->id }}"
                                        {{ old('asal_perolehan_id') == $asal->id ? 'selected' : '' }}>
                                        {{ $asal->nama_asal_perolehan }}
                                    </option>
                                @endforeach
                            </select>

                            @error('asal_perolehan_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Kondisi --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Kondisi <span class="text-danger">*</span>
                            </label>

                            <select name="kondisi" class="form-select">
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Baik"
                                    {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>
                                    Baik
                                </option>

                                <option value="Kurang baik"
                                    {{ old('kondisi') == 'Kurang baik' ? 'selected' : '' }}>
                                    Kurang Baik
                                </option>

                                <option value="Rusak berat"
                                    {{ old('kondisi') == 'Rusak berat' ? 'selected' : '' }}>
                                    Rusak Berat
                                </option>
                            </select>

                            @error('kondisi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Keterangan --}}
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>

                            <textarea name="keterangan"
                                      class="form-control"
                                      rows="3">{{ old('keterangan') }}</textarea>
                        </div>

                        {{-- Foto Elektronik --}}
                        <div class="mb-3">
                            <label class="form-label">Foto Elektronik</label>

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
                    <a href="{{ route('aset_elektronik.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-success">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const fields = document.querySelectorAll('input, select, textarea');

    fields.forEach(field => {

        function hideError()
        {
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