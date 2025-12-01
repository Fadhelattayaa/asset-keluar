@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Detail User</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 200px;">Username</th>
                    <td>{{ $user->username }}</td>
                </tr>
                <tr>
                    <th>Nama Depan</th>
                    <td>{{ $user->nama_depan }}</td>
                </tr>
                <tr>
                    <th>Nama Belakang</th>
                    <td>{{ $user->nama_belakang }}</td>
                </tr>
                <tr>
                    <th>Role</th>
                    <td>{{ $user->getRoleNames()->first() }}</td>
                </tr>
            </table>

            <div class="mt-3 text-end">
                <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
