@extends('layouts.app')

@section('title', 'Edit Aset Kendaraan')

@section('content')
<div class="container mt-4">
    <h4>Edit Aset Kendaraan</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('aset_kendaraan.update', $asetKendaraan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- ================= KIRI ================= --}}
                    <div class="col-md-6">

                        <div class="mb-3">
                            <label class="form-label">Kode Aset</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $asetKendaraan->kode_aset }}"
                                   disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Kendaraan</label>
                            <input type="text" name="nama_kendaraan" class="form-control"
                                   value="{{ old('nama_kendaraan', $asetKendaraan->nama_kendaraan) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kendaraan</label>
                            <select name="jenis_kendaraan" class="form-select">
                                <option value="Motor" {{ old('jenis_kendaraan', $asetKendaraan->jenis_kendaraan)=='Motor' ? 'selected' : '' }}>Motor</option>
                                <option value="Mobil" {{ old('jenis_kendaraan', $asetKendaraan->jenis_kendaraan)=='Mobil' ? 'selected' : '' }}>Mobil</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Merek</label>
                            <input type="text" name="merek" class="form-control"
                                   value="{{ old('merek', $asetKendaraan->merek) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Perolehan</label>
                            <input type="date" name="tanggal_perolehan" class="form-control"
                                   value="{{ old('tanggal_perolehan', $asetKendaraan->tanggal_perolehan) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Asal Perolehan</label>
                            <select name="asal_perolehan_id" class="form-select">
                                @foreach ($asalPerolehans as $asal)
                                    <option value="{{ $asal->id }}"
                                        {{ old('asal_perolehan_id', $asetKendaraan->asal_perolehan_id)==$asal->id ? 'selected' : '' }}>
                                        {{ $asal->nama_asal_perolehan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Polisi</label>
                            <input type="text" name="nomor_polisi" class="form-control"
                                   value="{{ old('nomor_polisi', $asetKendaraan->nomor_polisi) }}">
                        </div>

                    </div>

                    {{-- ================= KANAN ================= --}}
                    <div class="col-md-6">

                        <div class="mb-3">
                            <label class="form-label">Nomor Rangka</label>
                            <input type="text" name="nomor_rangka" class="form-control"
                                   value="{{ old('nomor_rangka', $asetKendaraan->nomor_rangka) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Mesin</label>
                            <input type="text" name="nomor_mesin" class="form-control"
                                   value="{{ old('nomor_mesin', $asetKendaraan->nomor_mesin) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor BPKB</label>
                            <input type="text" name="nomor_bpkb" class="form-control"
                                   value="{{ old('nomor_bpkb', $asetKendaraan->nomor_bpkb) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <select name="kondisi" class="form-select">
                                <option value="Baik" {{ old('kondisi', $asetKendaraan->kondisi)=='Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Kurang baik" {{ old('kondisi', $asetKendaraan->kondisi)=='Kurang baik' ? 'selected' : '' }}>Kurang Baik</option>
                                <option value="Rusak berat" {{ old('kondisi', $asetKendaraan->kondisi)=='Rusak berat' ? 'selected' : '' }}>Rusak Berat</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $asetKendaraan->keterangan) }}</textarea>
                        </div>

                        {{-- FOTO KENDARAAN --}}

                                        <div class="mb-3">
                        <label class="form-label">Foto Kendaraan</label>

                        <div class="mb-2">
                            <img
                                id="preview-foto"
                                src="{{ $asetKendaraan->foto ? asset('storage/' . $asetKendaraan->foto) : '#' }}"
                                alt="Foto Kendaraan"
                                class="img-thumbnail"
                                style="max-width:200px; {{ $asetKendaraan->foto ? '' : 'display:none;' }}">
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

                </div> {{-- tutup col-md-6 kanan --}}
            </div> {{-- tutup row --}}

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('aset_kendaraan.index') }}"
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