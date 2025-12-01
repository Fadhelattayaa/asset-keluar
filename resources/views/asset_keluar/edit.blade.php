@extends('layouts.app')

@section('title', 'Edit Asset Keluar')

@section('content')
<div class="container mt-4">
    <h4>Edit Asset Keluar</h4>

    {{-- ====================== FORM PETUGAS LAPANGAN ====================== --}}
    @role('Petugas lapangan')
    <div class="card shadow-sm mt-3">
        <div class="card-body">

            <form action="{{ route('asset_keluar.update', $assetKeluar->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Titik Koordinat --}}
                <div class="mb-3">
                    <label class="form-label">Titik Koordinat</label>
                    <input type="text" name="titik_koordinat" class="form-control"
                        value="{{ old('titik_koordinat', $assetKeluar->titik_koordinat) }}"
                        placeholder="-7.12345, 112.54321">
                </div>

                {{-- Foto --}}
            <div class="mb-3">
                <label class="form-label">Foto</label>

                {{-- FOTO LAMA --}}
                <div class="mb-2">
                    <img id="fotoPreviewPL"
                         src="{{ $assetKeluar->foto ? asset('storage/'.$assetKeluar->foto) : '#' }}"
                         width="160"
                         class="rounded border {{ $assetKeluar->foto ? '' : 'd-none' }}">
                </div>

                <input type="file" name="foto" id="fotoInputPL" class="form-control" accept="image/*">
            </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('asset_keluar.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>

            </form>

        </div>
    </div>
    @endrole



    {{-- ====================== FORM ADMIN & SUPERADMIN ====================== --}}
    {{-- ====================== FORM ADMIN & SUPERADMIN ====================== --}}
@hasrole('Superadmin|Admin')
<div class="card shadow-sm mt-3">
    <div class="card-body">

        <form action="{{ route('asset_keluar.update', $assetKeluar->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Peminjam --}}
            <div class="mb-3" id="group-peminjam">
                <label class="form-label">Peminjam / Penerima</label>

                @if($assetKeluar->keterangan == 'dikembalikan')
                    {{-- Readonly ketika sudah dikembalikan --}}
                    <input type="text" class="form-control" value="{{ $assetKeluar->peminjam->nama ?? '-' }}" readonly>
                    <input type="hidden" name="peminjam_id" value="{{ $assetKeluar->peminjam_id }}">
                @else
                    <select name="peminjam_id" class="form-select" id="select-peminjam">
                        <option value="">-- Pilih Peminjam / penerima --</option>
                    
                        @foreach($peminjams as $peminjam)
                            <option value="{{ $peminjam->id }}"
                                {{ old('peminjam_id', $assetKeluar->peminjam_id) == $peminjam->id ? 'selected' : '' }}>
                                {{ $peminjam->nama }}
                                @if($peminjam->jenis_peminjam === 'Instansi' && $peminjam->instansi)
                                    ({{ $peminjam->instansi }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            {{-- Asset --}}
            <div class="mb-3">
                <label class="form-label">Asset</label>
                <select name="asset_id" class="form-select" required>
                    <option value="">-- Pilih Asset --</option>
                    @foreach($assets as $asset)
                        <option value="{{ $asset->id }}"
                            {{ old('asset_id', $assetKeluar->asset_id) == $asset->id ? 'selected' : '' }}>
                            {{ $asset->barang->nama_barang }} - {{ $asset->merk }} ({{ $asset->register }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Titik Koordinat --}}
            <div class="mb-3" id="group-koordinat">
                <label class="form-label">Titik Koordinat</label>
                <input type="text" name="titik_koordinat" class="form-control"
                    value="{{ old('titik_koordinat', $assetKeluar->titik_koordinat) }}">
            </div>

            {{-- Foto --}}
            <div class="mb-3">
                <label class="form-label">Foto</label>
                            
                <div class="mb-2">
                    <img id="fotoPreview" 
                         src="{{ $assetKeluar->foto ? asset('storage/'.$assetKeluar->foto) : '#' }}" 
                         alt="Foto Asset" 
                         width="150" 
                         class="rounded border {{ $assetKeluar->foto ? '' : 'd-none' }}">
                </div>
            
                <input type="file" name="foto" id="fotoInput" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
            </div>


            {{-- Tanggal Mulai --}}
            <div class="mb-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $assetKeluar->tanggal_mulai) }}" class="form-control" required>
            </div>

            {{-- Tanggal Berakhir --}}
            <div class="mb-3" id="group-berakhir">
                <label class="form-label">Tanggal Berakhir</label>
                <input type="date" name="tanggal_berakhir" value="{{ old('tanggal_berakhir', $assetKeluar->tanggal_berakhir) }}" class="form-control">
            </div>

            {{-- Keterangan --}}
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <select name="keterangan" class="form-select" id="select-keterangan" required>
                    <option value="dihibahkan" {{ $assetKeluar->keterangan=='dihibahkan'?'selected':'' }}>Dihibahkan</option>
                    <option value="peminjaman" {{ $assetKeluar->keterangan=='peminjaman'?'selected':'' }}>Peminjaman</option>
                    <option value="penempatan" {{ $assetKeluar->keterangan=='penempatan'?'selected':'' }}>Penempatan</option>
                    <option value="dikembalikan" {{ $assetKeluar->keterangan=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                </select>
            </div>

            {{-- Catatan --}}
            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control">{{ old('catatan', $assetKeluar->catatan) }}</textarea>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('asset_keluar.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>

        </form>

    </div>
</div>
@endhasrole


{{-- Script Preview Foto --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    // ========== ADMIN & SUPERADMIN ==========
    const fotoInput = document.getElementById('fotoInput');
    const preview = document.getElementById('fotoPreview');

    if (fotoInput && preview) {
        const oldPhoto = preview.src;

        fotoInput.addEventListener('change', function(event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                preview.src = oldPhoto;
            }
        });
    }


    // ========== PETUGAS LAPANGAN ==========
    const fotoInputPL = document.getElementById('fotoInputPL');
    const previewPL = document.getElementById('fotoPreviewPL');

    if (fotoInputPL && previewPL) {
        const oldPhotoPL = previewPL.src;

        fotoInputPL.addEventListener('change', function(event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewPL.src = e.target.result;
                    previewPL.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                previewPL.src = oldPhotoPL;
            }
        });
    }

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const selectKet = document.getElementById("select-keterangan");

    const divPeminjam = document.getElementById("group-peminjam");
    const divKoordinat = document.getElementById("group-koordinat");
    const divBerakhir = document.getElementById("group-berakhir");

    function updateForm() {
        const val = selectKet.value;

        // Reset default
        divPeminjam.style.display = "block";
        divKoordinat.style.display = "block";
        divBerakhir.style.display = "block";

        if (val === "penempatan") {
            divPeminjam.style.display = "none";
        }

        if (val === "dihibahkan") {
            divBerakhir.style.display = "none";
        }

        if (val === "dikembalikan") {
            divPeminjam.style.display = "block"; // history harus tetap terlihat
        }
    }

    updateForm();
    selectKet.addEventListener("change", updateForm);
});
</script>


@endsection
    