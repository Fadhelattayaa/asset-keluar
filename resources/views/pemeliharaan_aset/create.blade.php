@extends('layouts.app')

@section('title', 'Tambah Pemeliharaan Aset')

@section('content')
<div class="container mt-4">
    <h4>Tambah Pemeliharaan Aset</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('pemeliharaan_aset.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- ================= KIRI ================= --}}
                <div class="col-md-6">
                
                    {{-- No Pemeliharaan --}}
                    <div class="mb-3">
                        <label class="form-label">No Pemeliharaan</label>
                                        
                        <input type="text"
                               class="form-control"
                               value="{{ $noPemeliharaan }}"
                               disabled>
                    </div>
                
                    {{-- Jenis Aset --}}
                    <div class="mb-3">
                        <label class="form-label">Jenis Aset <span class="text-danger">*</span></label>
                    
                        <select id="jenis_aset"
                                name="jenis_aset"
                                class="form-select">
                    
                            <option value="">-- Pilih Jenis --</option>
                    
                            <option value="kendaraan"
                                {{ old('jenis_aset')=='kendaraan'?'selected':'' }}>
                                Kendaraan
                            </option>
                        
                            <option value="elektronik"
                                {{ old('jenis_aset')=='elektronik'?'selected':'' }}>
                                Elektronik
                            </option>
                        
                            <option value="perabot_kantor"
                                {{ old('jenis_aset')=='perabot_kantor'?'selected':'' }}>
                                Perabot Kantor
                            </option>
                        
                        </select>
                    
                        @error('jenis_aset')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                
                    {{-- Kode Aset --}}
                    <div class="mb-3">
                        <label class="form-label">Kode Aset <span class="text-danger">*</span></label>
                    
                        <select name="kode_aset"
                                id="kode_aset"
                                class="form-select">
                    
                            <option value="">-- Pilih Kode Aset --</option>
                    
                        </select>
                    
                        @error('kode_aset')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                
                </div>
                
                {{-- ================= KANAN ================= --}}
                <div class="col-md-6">
                
                    {{-- Jenis Pemeliharaan --}}
                    <div class="mb-3">
                        <label class="form-label">Jenis Pemeliharaan <span class="text-danger">*</span></label>
                    
                        <input type="text"
                               name="jenis_pemeliharaan"
                               class="form-control"
                               value="{{ old('jenis_pemeliharaan') }}">
                    
                        @error('jenis_pemeliharaan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                
                    {{-- Tanggal Pemeliharaan --}}
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pemeliharaan <span class="text-danger">*</span></label>
                    
                        <input type="date"
                               name="tanggal_pemeliharaan"
                               class="form-control"
                               value="{{ old('tanggal_pemeliharaan') }}">
                    
                        @error('tanggal_pemeliharaan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                
                    {{-- Biaya Pemeliharaan --}}
                    <div class="mb-3">
                        <label class="form-label">Biaya Pemeliharaan <span class="text-danger">*</span></label>
                    
                        <input type="number"
                               name="biaya"
                               class="form-control"
                               value="{{ old('biaya') }}"
                               placeholder="Masukkan biaya pemeliharaan">
                    
                        @error('biaya')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('pemeliharaan_aset.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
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