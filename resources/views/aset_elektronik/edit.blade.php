@extends('layouts.app')

@section('title', 'Edit Aset Elektronik')

@section('content')
<div class="container mt-4">
    <h4>Edit Aset Elektronik</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('aset_elektronik.update', $asetElektronik->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- ================= KIRI ================= --}}
                    <div class="col-md-6">

                        <div class="mb-3">
                            <label class="form-label">Kode Aset</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $asetElektronik->kode_aset }}"
                                   disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Elektronik</label>
                            <input type="text"
                                   name="nama_elektronik"
                                   class="form-control"
                                   value="{{ old('nama_elektronik', $asetElektronik->nama_elektronik) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Merek</label>
                            <input type="text"
                                   name="merek"
                                   class="form-control"
                                   value="{{ old('merek', $asetElektronik->merek) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Seri</label>
                            <input type="text"
                                   name="nomor_seri"
                                   class="form-control"
                                   value="{{ old('nomor_seri', $asetElektronik->nomor_seri) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Perolehan</label>
                            <input type="date"
                                   name="tanggal_perolehan"
                                   class="form-control"
                                   value="{{ old('tanggal_perolehan', $asetElektronik->tanggal_perolehan) }}">
                        </div>

                    </div>

                    {{-- ================= KANAN ================= --}}
                    <div class="col-md-6">

                        <div class="mb-3">
                            <label class="form-label">Asal Perolehan</label>
                            <select name="asal_perolehan_id" class="form-select">
                                @foreach ($asalPerolehans as $asal)
                                    <option value="{{ $asal->id }}"
                                        {{ old('asal_perolehan_id', $asetElektronik->asal_perolehan_id) == $asal->id ? 'selected' : '' }}>
                                        {{ $asal->nama_asal_perolehan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <select name="kondisi" class="form-select">
                                <option value="Baik"
                                    {{ old('kondisi', $asetElektronik->kondisi) == 'Baik' ? 'selected' : '' }}>
                                    Baik
                                </option>

                                <option value="Kurang baik"
                                    {{ old('kondisi', $asetElektronik->kondisi) == 'Kurang baik' ? 'selected' : '' }}>
                                    Kurang Baik
                                </option>

                                <option value="Rusak berat"
                                    {{ old('kondisi', $asetElektronik->kondisi) == 'Rusak berat' ? 'selected' : '' }}>
                                    Rusak Berat
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan"
                                      class="form-control"
                                      rows="3">{{ old('keterangan', $asetElektronik->keterangan) }}</textarea>
                        </div>

                        {{-- FOTO ELEKTRONIK --}}
                        <div class="mb-3">
                            <label class="form-label">Foto Elektronik</label>

                            <div class="mb-2">
                                <img
                                    id="preview-foto"
                                    src="{{ $asetElektronik->foto ? asset('storage/' . $asetElektronik->foto) : '#' }}"
                                    alt="Foto Elektronik"
                                    class="img-thumbnail"
                                    style="max-width:200px; {{ $asetElektronik->foto ? '' : 'display:none;' }}">
                            </div>

                            <input type="file"
                                   name="foto"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png"
                                   onchange="previewFoto(event)">

                            <small class="text-muted">
                                Pilih foto baru jika ingin mengganti foto lama.
                            </small>
                        </div>

                    </div> 
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('aset_elektronik.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-success">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
function previewFoto(event)
{
    const file = event.target.files[0];

    if (!file) return;

    const preview = document.getElementById('preview-foto');

    preview.src = URL.createObjectURL(file);
    preview.style.display = 'block';
}
</script>
@endsection