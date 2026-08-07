@extends('layouts.app')

@section('title', 'Edit Penghapusan Aset')

@section('content')
<div class="container mt-4">
    <h4>Edit Penghapusan Aset</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('penghapusan_aset.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- ================= KIRI ================= --}}
                    <div class="col-md-6">

                        {{-- No Penghapusan --}}
                        <div class="mb-3">
                            <label class="form-label">No Penghapusan</label>
                                                
                            <input type="text"
                                   class="form-control"
                                   value="{{ $data->no_penghapusan }}"
                                   disabled>
                        </div>

                        {{-- Jenis Aset --}}
                        <div class="mb-3">
                            <label class="form-label">Jenis Aset</label>

                            <select id="jenis_aset"
                                    name="jenis_aset"
                                    class="form-select">

                                <option value="kendaraan"
                                    {{ old('jenis_aset',$data->jenis_aset)=='kendaraan'?'selected':'' }}>
                                    Kendaraan
                                </option>

                                <option value="elektronik"
                                    {{ old('jenis_aset',$data->jenis_aset)=='elektronik'?'selected':'' }}>
                                    Elektronik
                                </option>

                                <option value="perabot_kantor"
                                    {{ old('jenis_aset',$data->jenis_aset)=='perabot_kantor'?'selected':'' }}>
                                    Perabot Kantor
                                </option>

                            </select>
                        </div>

                        {{-- Kode Aset --}}
                        <div class="mb-3">
                            <label class="form-label">Kode Aset</label>

                            <select name="kode_aset"
                                    id="kode_aset"
                                    class="form-select">

                                <option value="">-- Pilih Kode Aset --</option>

                            </select>
                        </div>

                    </div>

                    {{-- ================= KANAN ================= --}}
                    <div class="col-md-6">

                        {{-- Tanggal Penghapusan --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Penghapusan</label>

                            <input type="date"
                                   name="tanggal_penghapusan"
                                   class="form-control"
                                   value="{{ old('tanggal_penghapusan',$data->tanggal_penghapusan) }}">
                        </div>

                        {{-- Metode Penghapusan --}}
                        <div class="mb-3">
                            <label class="form-label">Metode Penghapusan</label>

                            <input type="text"
                                   name="metode_penghapusan"
                                   class="form-control"
                                   value="{{ old('metode_penghapusan',$data->metode_penghapusan) }}">
                        </div>

                        {{-- Alasan Penghapusan --}}
                        <div class="mb-3">
                            <label class="form-label">Alasan Penghapusan</label>

                            <input type="text"
                                   name="alasan_penghapusan"
                                   class="form-control"
                                   value="{{ old('alasan_penghapusan',$data->alasan_penghapusan) }}">
                        </div>

                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('penghapusan_aset.index') }}"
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

{{-- ================= SCRIPT ================= --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let asetData = @json($aset);

$(document).ready(function () {

    let selectedJenis = "{{ old('jenis_aset',$data->jenis_aset) }}";
    let selectedKode  = "{{ old('kode_aset',$data->kode_aset) }}";

    // load pertama
    renderAset(selectedJenis, selectedKode);

    // ganti jenis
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