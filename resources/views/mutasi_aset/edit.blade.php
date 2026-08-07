@extends('layouts.app')

@section('title', 'Edit Mutasi Aset')

@section('content')
<div class="container mt-4">
    <h4>Edit Mutasi Aset</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('mutasi_aset.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- ================= KIRI ================= --}}
                    <div class="col-md-6">

                        {{-- No Mutasi --}}
                        <div class="mb-3">
                            <label class="form-label">No Mutasi</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $data->no_mutasi }}"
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
                            <label class="form-label">Kode Aset</label>

                            <select name="kode_aset"
                                    id="kode_aset"
                                    class="form-select">

                                <option value="">-- Pilih Kode Aset --</option>

                                @foreach($aset as $item)
                                    <option value="{{ $item->kode_aset }}"
                                        data-jenis="{{ $item->jenis_aset }}"
                                        data-lokasi="{{ $item->lokasi }}"
                                        {{ old('kode_aset', $data->kode_aset) == $item->kode_aset ? 'selected' : '' }}>
                                        {{ $item->kode_aset }} ({{ $item->nama_aset }})
                                    </option>
                                @endforeach
                                
                            </select>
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
                            <label class="form-label">Lokasi Baru</label>
                            <input type="text"
                                   name="lokasi_baru"
                                   class="form-control"
                                   value="{{ old('lokasi_baru',$data->lokasi_baru) }}">
                        </div>

                        {{-- Tanggal Mutasi --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mutasi</label>
                            <input type="date"
                                   name="tanggal_mutasi"
                                   class="form-control"
                                   value="{{ old('tanggal_mutasi',$data->tanggal_mutasi) }}">
                        </div>

                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('mutasi_aset.index') }}"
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

        switch (option.dataset.jenis) {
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
                jenis.value = option.dataset.jenis;
        }

        lokasi.value = option.dataset.lokasi;
    }

    kode.addEventListener('change', loadData);

    loadData();
});
</script>

@endsection