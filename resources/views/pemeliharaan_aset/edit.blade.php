@extends('layouts.app')

@section('title', 'Edit Pemeliharaan Aset')

@section('content')
<div class="container mt-4">
    <h4>Edit Pemeliharaan Aset</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('pemeliharaan_aset.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                     {{-- ================= KIRI ================= --}}
                    <div class="col-md-6">
                    
                        {{-- No Pemeliharaan --}}
                        <div class="mb-3">
                            <label class="form-label">No Pemeliharaan</label>
                                                
                            <input type="text"
                                   class="form-control"
                                   value="{{ $data->no_pemeliharaan }}"
                                   disabled>
                        </div>
                    
                        {{-- Jenis Aset --}}
                        <div class="mb-3">
                            <label class="form-label">Jenis Aset</label>
                        
                            <select id="jenis_aset"
                                    name="jenis_aset"
                                    class="form-select">
                        
                                <option value="">-- Pilih Jenis --</option>
                        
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
                    
                        {{-- Jenis Pemeliharaan --}}
                        <div class="mb-3">
                            <label class="form-label">Jenis Pemeliharaan</label>
                        
                            <input type="text"
                                   name="jenis_pemeliharaan"
                                   class="form-control"
                                   value="{{ old('jenis_pemeliharaan',$data->jenis_pemeliharaan) }}">
                        </div>
                    
                        {{-- Tanggal Pemeliharaan --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Pemeliharaan</label>
                        
                            <input type="date"
                                   name="tanggal_pemeliharaan"
                                   class="form-control"
                                   value="{{ old('tanggal_pemeliharaan',$data->tanggal_pemeliharaan) }}">
                        </div>
                    
                        {{-- Biaya Pemeliharaan --}}
                        <div class="mb-3">
                            <label class="form-label">Biaya Pemeliharaan</label>
                        
                            <input type="number"
                                   name="biaya"
                                   class="form-control"
                                   value="{{ old('biaya',$data->biaya) }}">
                        </div>
                    
                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('pemeliharaan_aset.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Update</button>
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

    let selectedJenis = "{{ old('jenis_aset', $data->jenis_aset) }}";
    let selectedKode  = "{{ old('kode_aset', $data->kode_aset) }}";

    renderAset(selectedJenis, selectedKode);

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