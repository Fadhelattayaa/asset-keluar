@extends('layouts.app')

@section('title', 'Detail Role')

@section('content')

<div class="container mt-4">
    <h4>Detail Role: {{ $role->name }}</h4>

    <div class="card mt-3">
        <div class="card-body">
            @php
                $grouped = $role->permissions->groupBy(function ($p) {
                    return explode('-', $p->name)[1] ?? 'lainnya';
                });
            @endphp

            @foreach ($grouped as $module => $permissions)
                <div class="mb-3">
                    <h6 class="text-capitalize">
                        {{ str_replace('_',' ', $module) }}
                    </h6>
                    @foreach ($permissions as $permission)
                        <span class="badge bg-secondary me-1 mb-1">
                            {{ explode('-', $permission->name)[0] }}
                        </span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-3 text-end">
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
</div>

@endsection
