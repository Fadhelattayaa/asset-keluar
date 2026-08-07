@extends('layouts.app')

@section('title', 'Tambah Role')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Tambah Role Baru</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

                {{-- Nama Role --}}
                <div class="mb-3">
                    <label class="form-label">Nama Role<span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">

                    @php
                        $modules = [
                            'aset_kendaraan' => '🚗 Aset Kendaraan',
                            'aset_elektronik' => '💻 Aset Elektronik',
                            'aset_perabot_kantor' => '🪑 Aset Perabot Kantor',
                            'peminjaman_aset' => '🤝 Peminjaman Aset',
                            'penempatan_aset' => '📍 Penempatan Aset',
                            'mutasi_aset' => '🔄 Mutasi Aset',
                            'pemeliharaan_aset' => '🔧 Pemeliharaan Aset',
                            'penghapusan_aset' => '🗑️ Penghapusan Aset',
                            'asal_perolehan' => '🏷️ Asal Perolehan',
                        ];
                    @endphp

                    {{-- LOOP MODUL --}}
                    @foreach ($modules as $key => $label)
                        <div class="col-md-4 mb-3">
                            <h6 class="fw-bold">{{ $label }}</h6>

                            <div class="form-check">
                                <input class="form-check-input check-all" type="checkbox">
                                <label class="form-check-label fw-semibold">Semua</label>
                            </div>

                            @foreach ($permissions->filter(fn($p) => Str::contains($p->name, $key)) as $permission)

                                @php
                                    $nama = $permission->name;
                                    $nama = str_replace($key, '', $nama);
                                    $nama = str_replace(['lihat-','detail-','tambah-','edit-','hapus-','cetak-','laporan_'], 
                                                        ['Lihat ','Detail ','Tambah ','Edit ','Hapus ','Cetak ','Laporan '], $nama);
                                    $nama = str_replace(['-','_'], ' ', $nama);
                                @endphp

                                <div class="form-check ms-3">
                                    <input class="form-check-input perm-item"
                                           type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->name }}">
                                    <label class="form-check-label">
                                        {{ $nama }}
                                    </label>
                                </div>

                            @endforeach
                        </div>
                    @endforeach


                    {{-- PEMINJAM --}}
                    <div class="col-md-4 mb-3">
                        <h6 class="fw-bold">👤 Peminjam</h6>

                        <div class="form-check">
                            <input class="form-check-input check-all" type="checkbox">
                            <label class="form-check-label fw-semibold">Semua</label>
                        </div>

                        @foreach ($permissions->filter(function ($p) {
                            return Str::contains($p->name, 'peminjam') &&
                                   !Str::contains($p->name, 'peminjaman_aset');
                        }) as $permission)

                            <div class="form-check ms-3">
                                <input class="form-check-input perm-item"
                                       type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->name }}">
                                <label class="form-check-label">
                                    {{ str_replace(['-','_'], ' ', $permission->name) }}
                                </label>
                            </div>

                        @endforeach
                    </div>


                    {{-- USER --}}
                    <div class="col-md-4 mb-3">
                        <h6 class="fw-bold">👥 User</h6>

                        <div class="form-check">
                            <input class="form-check-input check-all" type="checkbox">
                            <label class="form-check-label fw-semibold">Semua</label>
                        </div>

                        @foreach ($permissions->filter(function ($p) {
                            return Str::contains($p->name, 'user') &&
                                   !Str::contains($p->name, 'role');
                        }) as $permission)

                            <div class="form-check ms-3">
                                <input class="form-check-input perm-item"
                                       type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->name }}">
                                <label class="form-check-label">
                                    {{ str_replace(['-','_'], ' ', $permission->name) }}
                                </label>
                            </div>

                        @endforeach
                    </div>


                    {{-- ROLE (SUDAH DIPISAH FIX) --}}
                    <div class="col-md-4 mb-3">
                        <h6 class="fw-bold">🧩 Role</h6>

                        <div class="form-check">
                            <input class="form-check-input check-all" type="checkbox">
                            <label class="form-check-label fw-semibold">Semua</label>
                        </div>

                        @foreach ($permissions->filter(function ($p) {
                            return Str::contains($p->name, 'role') &&
                                   !Str::contains($p->name, 'user') &&
                                   !Str::contains($p->name, 'asal_perolehan');
                        }) as $permission)

                            <div class="form-check ms-3">
                                <input class="form-check-input perm-item"
                                       type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->name }}">
                                <label class="form-check-label">
                                    {{ str_replace(['-','_'], ' ', $permission->name) }}
                                </label>
                            </div>

                        @endforeach
                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT CHECK ALL --}}
<script>
document.querySelectorAll('.check-all').forEach(function (checkAll) {
    checkAll.addEventListener('change', function () {
        let parent = this.closest('.col-md-4');
        parent.querySelectorAll('.perm-item').forEach(function (item) {
            item.checked = checkAll.checked;
        });
    });
});
</script>

{{-- Script supaya pesan error hilang otomatis saat mengetik --}}
<script>
document.querySelectorAll("input, textarea, select").forEach(function(field) {
    field.addEventListener("input", function() {
        let err = this.parentElement.querySelector("small.text-danger");
        if (err) err.remove();
    });
});
</script>

@endsection