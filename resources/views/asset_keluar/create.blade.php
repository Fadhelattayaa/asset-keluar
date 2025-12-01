@extends('layouts.app')

@section('title', 'Tambah Asset Keluar')

@section('content')
<div class="container mt-4">
    <h4>Tambah Asset Keluar</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('asset_keluar.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    {{-- Peminjam --}}
                    <div class="col-md-6 mb-3" id="group-peminjam">
                        <label>Peminjam / Penerima</label>
                        <select name="peminjam_id" class="form-select" id="select-peminjam">
                            <option value="">-- Pilih Peminjam / Penerima --</option>
                        
                            @foreach($peminjams as $peminjam)
                                <option value="{{ $peminjam->id }}">
                                    {{ $peminjam->nama }}
                                    @if($peminjam->jenis_peminjam === 'Instansi' && $peminjam->instansi)
                                        ({{ $peminjam->instansi }})
                                    @endif
                                </option>
                            @endforeach
                            
                        </select>
                    </div>
                    {{-- Asset --}}
                    <div class="col-md-6 mb-3">
                        <label>Asset<span class="text-danger">*</span></label>
                        <select name="asset_id" class="form-select">
                            <option value="">-- Pilih Asset --</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}">
                                    {{ $asset->barang->nama_barang }} - {{ $asset->merk }} ({{ $asset->register }})
                                </option>
                            @endforeach
                        </select>
                        @error('asset_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Titik Koordinat --}}
                    <div class="col-md-6 mb-3" id="group-koordinat">
                        <label>Titik Koordinat</label>
                        <input type="text" name="titik_koordinat" class="form-control"
                               placeholder="contoh: -7.12345, 112.54321">
                    </div>

                    {{-- Foto --}}
                    <div class="col-md-6 mb-3">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control" id="fotoInput" accept="image/*">
                        <div class="mt-2">
                            <img id="previewFoto" src="#" alt="Preview Foto" 
                                 class="img-thumbnail d-none" width="200">
                        </div>
                    </div>

                    {{-- Tanggal Mulai --}}
                    <div class="col-md-6 mb-3">
                        <label>Tanggal Mulai<span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_mulai" class="form-control">
                        @error('tanggal_mulai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Tanggal Berakhir --}}
                    <div class="col-md-6 mb-3" id="group-berakhir">
                        <label>Tanggal Berakhir</label>
                        <input type="date" name="tanggal_berakhir" class="form-control">
                    </div>

                    {{-- Keterangan --}}
                    <div class="col-md-6 mb-3">
                        <label>Keterangan<span class="text-danger">*</span></label>
                        <select name="keterangan" id="select-keterangan" class="form-select">
                            <option value="">-- Pilih Keterangan --</option>
                            <option value="dihibahkan">Dihibahkan</option>
                            <option value="peminjaman">Peminjaman</option>
                            <option value="penempatan">Penempatan</option>
                        </select>
                        @error('keterangan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Catatan --}}
                    <div class="col-md-6 mb-3">
                        <label>Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control"></textarea>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('asset_keluar.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script Preview Foto --}}
<script>
    document.getElementById('fotoInput').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewFoto');

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '#';
            preview.classList.add('d-none');
        }
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const selectKet = document.getElementById("select-keterangan");

    const divPeminjam = document.getElementById("group-peminjam");
    const divKoordinat = document.getElementById("group-koordinat");
    const divBerakhir = document.getElementById("group-berakhir");

    const selectPeminjam = document.getElementById("select-peminjam");

    function updateForm() {
        const val = selectKet.value;

        // RESET DEFAULT
        divPeminjam.style.display = "block";
        divKoordinat.style.display = "block";
        divBerakhir.style.display = "block";
        selectPeminjam.disabled = false;   // ← WAJIB! Agar tidak kekunci

        // === DIHIBAHKAN ===
        if (val === "dihibahkan") {
            divBerakhir.style.display = "none";
        }

        // === PENEMPATAN ===
        if (val === "penempatan") {
            divPeminjam.style.display = "none";
            selectPeminjam.value = "";      // hapus pilihan sebelumnya
            selectPeminjam.disabled = true; // jangan terkirim ke controller
        }
    }

    updateForm();
    selectKet.addEventListener("change", updateForm);
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const fields = document.querySelectorAll('input, select, textarea');

    fields.forEach(field => {

        function hideError() {
            // Ambil elemen setelah input/select
            let nextEl = field.nextElementSibling;

            // Kalau elemen itu adalah error, sembunyikan
            if (nextEl && nextEl.classList.contains('text-danger')) {
                nextEl.style.display = 'none';
            }
        }

        field.addEventListener('input', hideError);
        field.addEventListener('change', hideError);
    });

});
</script>



@endsection
