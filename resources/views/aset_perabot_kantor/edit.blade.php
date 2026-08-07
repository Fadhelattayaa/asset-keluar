@extends('layouts.app')

@section('title', 'Edit Aset Perabot Kantor')

@section('content')
<div class="container mt-4">
    <h4>Edit Aset Perabot Kantor</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('aset_perabot_kantor.update', $asetPerabotKantor->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- ================= KIRI ================= --}}
                    <div class="col-md-6">

                        {{-- Kode Aset --}}
                        <div class="mb-3">
                            <label class="form-label">Kode Aset</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $asetPerabotKantor->kode_aset }}"
                                   disabled>
                        </div>

                        {{-- Nama Perabot --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Perabot</label>
                            <input type="text"
                                   name="nama_perabot"
                                   class="form-control"
                                   value="{{ old('nama_perabot', $asetPerabotKantor->nama_perabot) }}">
                        </div>

                        {{-- Jenis Perabot --}}
                        <div class="mb-3">
                            <label class="form-label">Jenis Perabot</label>
                            <input type="text"
                                   name="jenis_perabot"
                                   class="form-control"
                                   value="{{ old('jenis_perabot', $asetPerabotKantor->jenis_perabot) }}">
                        </div>

                        {{-- Bahan --}}
                        <div class="mb-3">
                            <label class="form-label">Bahan</label>
                            <input type="text"
                                   name="bahan"
                                   class="form-control"
                                   value="{{ old('bahan', $asetPerabotKantor->bahan) }}">
                        </div>

                        {{-- Merek --}}
                        <div class="mb-3">
                            <label class="form-label">Merek</label>
                            <input type="text"
                                   name="merek"
                                   class="form-control"
                                   value="{{ old('merek', $asetPerabotKantor->merek) }}">
                        </div>

                        {{-- Jumlah --}}
                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number"
                                   name="jumlah"
                                   min="1"
                                   class="form-control"
                                   value="{{ old('jumlah', $asetPerabotKantor->jumlah) }}">
                        </div>

                    </div>

                    {{-- ================= KANAN ================= --}}
                    <div class="col-md-6">

                        {{-- Tanggal Perolehan --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Perolehan</label>
                            <input type="date"
                                   name="tanggal_perolehan"
                                   class="form-control"
                                   value="{{ old('tanggal_perolehan', $asetPerabotKantor->tanggal_perolehan) }}">
                        </div>

                        {{-- Asal Perolehan --}}
                        <div class="mb-3">
                            <label class="form-label">Asal Perolehan</label>
                            <select name="asal_perolehan_id" class="form-select">
                                @foreach ($asalPerolehans as $asal)
                                    <option value="{{ $asal->id }}"
                                        {{ old('asal_perolehan_id', $asetPerabotKantor->asal_perolehan_id) == $asal->id ? 'selected' : '' }}>
                                        {{ $asal->nama_asal_perolehan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Kondisi --}}
                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <select name="kondisi" class="form-select">
                                <option value="Baik"
                                    {{ old('kondisi', $asetPerabotKantor->kondisi) == 'Baik' ? 'selected' : '' }}>
                                    Baik
                                </option>

                                <option value="Kurang baik"
                                    {{ old('kondisi', $asetPerabotKantor->kondisi) == 'Kurang baik' ? 'selected' : '' }}>
                                    Kurang Baik
                                </option>

                                <option value="Rusak berat"
                                    {{ old('kondisi', $asetPerabotKantor->kondisi) == 'Rusak berat' ? 'selected' : '' }}>
                                    Rusak Berat
                                </option>
                            </select>
                        </div>

                        {{-- Keterangan --}}
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan"
                                      class="form-control"
                                      rows="3">{{ old('keterangan', $asetPerabotKantor->keterangan) }}</textarea>
                        </div>

                        {{-- FOTO PERABOT --}}
                        <div class="mb-3">
                            <label class="form-label">Foto Perabot</label>

                            <div class="mb-2">
                                <img
                                    id="preview-foto"
                                    src="{{ $asetPerabotKantor->foto ? asset('storage/' . $asetPerabotKantor->foto) : '#' }}"
                                    alt="Foto Perabot"
                                    class="img-thumbnail"
                                    style="max-width:200px; {{ $asetPerabotKantor->foto ? '' : 'display:none;' }}">
                            </div>

                            <input type="file"
                                   name="foto"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png"
                                   onchange="previewFoto(event)">

                            <small class="text-muted">
                                Pilih foto baru jika ingin mengganti foto lama.
                            </small>

                            @error('foto')
                                <small class="text-danger d-block mt-1">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex justify-content-between align-items-center mt-4">

                    <a href="{{ route('aset_perabot_kantor.index') }}"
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