@extends('layouts.app')

@section('title', 'Edit Asal Perolehan')

@section('content')
<div class="container mt-4">
    <h4>Edit Asal Perolehan</h4>
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <form action="{{ route('asal_perolehan.update', $asal_perolehan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Asal Perolehan</label>
                    <input 
                        type="text" 
                        name="nama_asal_perolehan" 
                        class="form-control" 
                        value="{{ old('nama_asal_perolehan', $asal_perolehan->nama_asal_perolehan) }}" 
                        required>

                </div>

                <div class="d-flex justify-content-between mb-3">
                    <a href="{{ route('asal_perolehan.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
