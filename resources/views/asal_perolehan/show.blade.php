@extends('layouts.app')

@section('title', 'Detail Asal Perolehan')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Detail Asal Perolehan</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 200px;">Nama Asal Perolehan</th>
                    <td>{{ $asal_perolehan->nama_asal_perolehan }}</td>
                </tr>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('asal_perolehan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
