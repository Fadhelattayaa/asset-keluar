@extends('layouts.app')

@section('title', 'Tambah Mutasi Aset')

@section('content')
<div class="container mt-4">
    <h4>Tambah Mutasi Aset</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('mutasi_aset.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- ================= KIRI ================= --}}
                    <div class="col-md-6">

                        {{-- No Mutasi --}}
                        <div class="mb-3">
                            <label class="form-label">No Mutasi</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $noMutasi }}"
                                   disabled>
                        </div>

                        {{-- Jenis Aset --}}
                        <div class="mb-3">
                            <label class="form-label">Jenis Aset</label>
                            <input type="text"
                                   id="jenis_aset"
                                   class="form-control"
                                   disabled>
                        </div>

                        {{-- Kode Aset --}}
                        <div class="mb-3">
                            <label class="form-label">Kode Aset <span class="text-danger">*</span></label>

                            <select name="kode_aset" id="kode_aset" class="form-select">
                                <option value="">-- Pilih Kode Aset --</option>
                            
                                @foreach($aset as $item)
                                    <option value="{{ $item->kode_aset }}"
                                            data-jenis="{{ $item->jenis_aset }}"
                                            data-lokasi="{{ $item->lokasi }}"
                                            {{ old('kode_aset') == $item->kode_aset ? 'selected' : '' }}>
                                        {{ $item->kode_aset }} - {{ $item->nama_aset }}
                                    </option>
                                @endforeach
                                
                            </select>

                            @error('kode_aset')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    {{-- ================= KANAN ================= --}}
                    <div class="col-md-6">

                        {{-- Lokasi Lama --}}
                        <div class="mb-3">
                            <label class="form-label">Lokasi Lama</label>
                            <input type="text"
                                   id="lokasi_lama"
                                   class="form-control"
                                   disabled>
                        </div>

                        {{-- Lokasi Baru --}}
                        <div class="mb-3">
                            <label class="form-label">Lokasi Baru <span class="text-danger">*</span></label>

                            <input type="text"
                                   name="lokasi_baru"
                                   class="form-control"
                                   value="{{ old('lokasi_baru') }}">

                            @error('lokasi_baru')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Tanggal Mutasi --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mutasi <span class="text-danger">*</span></label>

                            <input type="date"
                                   name="tanggal_mutasi"
                                   class="form-control"
                                   value="{{ old('tanggal_mutasi') }}">

                            @error('tanggal_mutasi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('mutasi_aset.index') }}"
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

{{-- ================= SCRIPT ================= --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const kode = document.getElementById('kode_aset');
    const jenis = document.getElementById('jenis_aset');
    const lokasi = document.getElementById('lokasi_lama');

    function loadData() {

        const option = kode.options[kode.selectedIndex];

        if (!option.value) {
            jenis.value = '';
            lokasi.value = '';
            return;
        }

        let jenisAset = option.dataset.jenis;

        // Ubah tampilan jenis aset
        switch (jenisAset) {
            case 'kendaraan':
                jenis.value = 'Kendaraan';
                break;

            case 'elektronik':
                jenis.value = 'Elektronik';
                break;

            case 'perabot_kantor':
                jenis.value = 'Perabot Kantor';
                break;

            default:
                jenis.value = jenisAset;
        }

        // Ambil lokasi dari penempatan aset
        lokasi.value = option.dataset.lokasi;
    }

    kode.addEventListener('change', loadData);

    // jalankan saat halaman pertama dibuka
    loadData();

});
</script>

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
</script>

@endsection