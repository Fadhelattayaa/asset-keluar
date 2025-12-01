@extends('layouts.app')

@section('title', 'Tambah Asal Perolehan')

@section('content')
<div class="container mt-4">
    <h4>Tambah Asal Perolehan</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('asal_perolehan.store') }}" method="POST">
                @csrf

                {{-- Nama Asal Perolehan --}}
                <div class="mb-3">
                    <label class="form-label">Nama Asal Perolehan<span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        name="nama_asal_perolehan" 
                        class="form-control" 
                        value="{{ old('nama_asal_perolehan') }}">
                    @error('nama_asal_perolehan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('asal_perolehan.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
