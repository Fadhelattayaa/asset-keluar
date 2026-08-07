@extends('layouts.app')

@section('title', 'Tambah Peminjaman Aset')

@section('content')
<div class="container mt-4">
    <h4>Tambah Peminjaman Aset</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('peminjaman_aset.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- ================= KIRI ================= --}}
                    <div class="col-md-6">

                        {{-- No Peminjaman --}}
                        <div class="mb-3">
                            <label class="form-label">No Peminjaman</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $noPeminjaman }}"
                                   disabled>
                        </div>

                        {{-- Jenis Aset --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Jenis Aset <span class="text-danger">*</span>
                            </label>

                            <select id="jenis_aset" name="jenis_aset" class="form-select">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="kendaraan" {{ old('jenis_aset')=='kendaraan'?'selected':'' }}>
                                    Kendaraan
                                </option>
                                <option value="elektronik" {{ old('jenis_aset')=='elektronik'?'selected':'' }}>
                                    Elektronik
                                </option>
                                <option value="perabot_kantor" {{ old('jenis_aset')=='perabot_kantor'?'selected':'' }}>
                                    Perabot Kantor
                                </option>
                            </select>
                        </div>

                        {{-- Kode Aset --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Kode Aset <span class="text-danger">*</span>
                            </label>

                            <select name="kode_aset" id="kode_aset" class="form-select">
                                <option value="">-- Pilih Kode Aset --</option>
                            </select>
                        </div>

                    </div>

                    {{-- ================= KANAN ================= --}}
                    <div class="col-md-6">

                        {{-- Tanggal Pinjam --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Tanggal Pinjam <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal_pinjam"
                                   class="form-control"
                                   value="{{ old('tanggal_pinjam') }}">
                        </div>

                        {{-- Tanggal Kembali --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Kembali</label>

                            <input type="date"
                                   name="tanggal_kembali"
                                   class="form-control"
                                   value="{{ old('tanggal_kembali') }}">
                        </div>

                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('peminjaman_aset.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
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
let asetData = @json($aset);

$(document).ready(function () {

    let oldJenis = "{{ old('jenis_aset') }}";
    let oldKode  = "{{ old('kode_aset') }}";

    if (oldJenis) {
        renderAset(oldJenis, oldKode);
    }

    $('#jenis_aset').change(function () {
        renderAset($(this).val());
    });

});

function renderAset(jenis, selectedKode = null) {

    let data = asetData[jenis] || [];

    let html = '<option value="">-- Pilih Kode Aset --</option>';

    data.forEach(function(item){

        let selected = item.kode_aset == selectedKode ? 'selected' : '';

        html += `
            <option value="${item.kode_aset}" ${selected}>
                ${item.kode_aset} (${item.nama})
            </option>
        `;
    });

    $('#kode_aset').html(html);
}
</script>

@endsection