<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        Permission::create(['name'=> 'lihat-aset_kendaraan']);
        Permission::create(['name'=> 'tambah-aset_kendaraan']);
        Permission::create(['name'=> 'detail-aset_kendaraan']);
        Permission::create(['name'=> 'edit-aset_kendaraan']);
        Permission::create(['name'=> 'hapus-aset_kendaraan']);

        Permission::create(['name'=> 'lihat-aset_elektronik']);
        Permission::create(['name'=> 'tambah-aset_elektronik']);
        Permission::create(['name'=> 'detail-aset_elektronik']);
        Permission::create(['name'=> 'edit-aset_elektronik']);
        Permission::create(['name'=> 'hapus-aset_elektronik']);

        Permission::create(['name'=> 'lihat-aset_perabot_kantor']);
        Permission::create(['name'=> 'tambah-aset_perabot_kantor']);
        Permission::create(['name'=> 'detail-aset_perabot_kantor']);
        Permission::create(['name'=> 'edit-aset_perabot_kantor']);
        Permission::create(['name'=> 'hapus-aset_perabot_kantor']);

        Permission::create(['name'=> 'lihat-peminjaman_aset']);
        Permission::create(['name'=> 'tambah-peminjaman_aset']);
        Permission::create(['name'=> 'detail-peminjaman_aset']);
        Permission::create(['name'=> 'edit-peminjaman_aset']);
        Permission::create(['name'=> 'hapus-peminjaman_aset']);
        Permission::create(['name'=> 'approve-peminjaman_aset']);
        Permission::create(['name'=> 'reject-peminjaman_aset']);
        Permission::create(['name'=> 'selesai-peminjaman_aset']);

        Permission::create(['name'=> 'lihat-penempatan_aset']);
        Permission::create(['name'=> 'tambah-penempatan_aset']);
        Permission::create(['name'=> 'detail-penempatan_aset']);
        Permission::create(['name'=> 'edit-penempatan_aset']);
        Permission::create(['name'=> 'hapus-penempatan_aset']);

        Permission::create(['name'=> 'lihat-mutasi_aset']);
        Permission::create(['name'=> 'tambah-mutasi_aset']);
        Permission::create(['name'=> 'detail-mutasi_aset']);
        Permission::create(['name'=> 'edit-mutasi_aset']);
        Permission::create(['name'=> 'hapus-mutasi_aset']);

        Permission::create(['name'=> 'lihat-pemeliharaan_aset']);
        Permission::create(['name'=> 'tambah-pemeliharaan_aset']);
        Permission::create(['name'=> 'detail-pemeliharaan_aset']);
        Permission::create(['name'=> 'edit-pemeliharaan_aset']);
        Permission::create(['name'=> 'hapus-pemeliharaan_aset']);

        Permission::create(['name'=> 'lihat-penghapusan_aset']);
        Permission::create(['name'=> 'tambah-penghapusan_aset']);
        Permission::create(['name'=> 'detail-penghapusan_aset']);
        Permission::create(['name'=> 'edit-penghapusan_aset']);
        Permission::create(['name'=> 'hapus-penghapusan_aset']);

        Permission::create(['name'=> 'lihat-asal_perolehan']);
        Permission::create(['name'=> 'tambah-asal_perolehan']);
        Permission::create(['name'=> 'detail-asal_perolehan']);
        Permission::create(['name'=> 'edit-asal_perolehan']);
        Permission::create(['name'=> 'hapus-asal_perolehan']);
    
        Permission::create(['name'=> 'lihat-peminjam']);
        Permission::create(['name'=> 'tambah-peminjam']);
        Permission::create(['name'=> 'detail-peminjam']);
        Permission::create(['name'=> 'edit-peminjam']);
        Permission::create(['name'=> 'hapus-peminjam']);
        
        Permission::create(['name'=> 'lihat-user']);
        Permission::create(['name'=> 'tambah-user']);
        Permission::create(['name'=> 'detail-user']);
        Permission::create(['name'=> 'edit-user']);
        Permission::create(['name'=> 'hapus-user']);
        
        Permission::create(['name'=> 'lihat-role']);
        Permission::create(['name'=> 'tambah-role']);
        Permission::create(['name'=> 'detail-role']);
        Permission::create(['name'=> 'edit-role']);
        Permission::create(['name'=> 'hapus-role']);

        Permission::create(['name'=> 'lihat-laporan-peminjam']);
        Permission::create(['name'=> 'cetak-laporan-peminjam']);

        Permission::create(['name'=> 'lihat-laporan-aset_kendaraan']);
        Permission::create(['name'=> 'cetak-laporan-aset_kendaraan']);

        Permission::create(['name'=> 'lihat-laporan-aset_elektronik']);
        Permission::create(['name'=> 'cetak-laporan-aset_elektronik']);

        Permission::create(['name'=> 'lihat-laporan-aset_perabot_kantor']);
        Permission::create(['name'=> 'cetak-laporan-aset_perabot_kantor']);

        Permission::create(['name'=> 'lihat-laporan-peminjaman_aset']);
        Permission::create(['name'=> 'cetak-laporan-peminjaman_aset']);

        Permission::create(['name'=> 'lihat-laporan-penempatan_aset']);
        Permission::create(['name'=> 'cetak-laporan-penempatan_aset']);

        Permission::create(['name'=> 'lihat-laporan-mutasi_aset']);
        Permission::create(['name'=> 'cetak-laporan-mutasi_aset']);

        Permission::create(['name'=> 'lihat-laporan-pemeliharaan_aset']);
        Permission::create(['name'=> 'cetak-laporan-pemeliharaan_aset']);

        Permission::create(['name'=> 'lihat-laporan-penghapusan_aset']);
        Permission::create(['name'=> 'cetak-laporan-penghapusan_aset']);

        Role::create(['name'=> 'Admin']);

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-aset_kendaraan');
        $roleAdmin->givePermissionTo('tambah-aset_kendaraan');
        $roleAdmin->givePermissionTo('detail-aset_kendaraan');
        $roleAdmin->givePermissionTo('edit-aset_kendaraan');
        $roleAdmin->givePermissionTo('hapus-aset_kendaraan');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-aset_elektronik');
        $roleAdmin->givePermissionTo('tambah-aset_elektronik');
        $roleAdmin->givePermissionTo('detail-aset_elektronik');
        $roleAdmin->givePermissionTo('edit-aset_elektronik');
        $roleAdmin->givePermissionTo('hapus-aset_elektronik');
        
        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-aset_perabot_kantor');
        $roleAdmin->givePermissionTo('tambah-aset_perabot_kantor');
        $roleAdmin->givePermissionTo('detail-aset_perabot_kantor');
        $roleAdmin->givePermissionTo('edit-aset_perabot_kantor');
        $roleAdmin->givePermissionTo('hapus-aset_perabot_kantor');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-peminjaman_aset');
        $roleAdmin->givePermissionTo('approve-peminjaman_aset');
        $roleAdmin->givePermissionTo('reject-peminjaman_aset');
        $roleAdmin->givePermissionTo('selesai-peminjaman_aset');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-penempatan_aset');
        $roleAdmin->givePermissionTo('tambah-penempatan_aset');
        $roleAdmin->givePermissionTo('detail-penempatan_aset');
        $roleAdmin->givePermissionTo('edit-penempatan_aset');
        $roleAdmin->givePermissionTo('hapus-penempatan_aset');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-mutasi_aset');
        $roleAdmin->givePermissionTo('tambah-mutasi_aset');
        $roleAdmin->givePermissionTo('detail-mutasi_aset');
        $roleAdmin->givePermissionTo('edit-mutasi_aset');
        $roleAdmin->givePermissionTo('hapus-mutasi_aset');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-pemeliharaan_aset');
        $roleAdmin->givePermissionTo('tambah-pemeliharaan_aset');
        $roleAdmin->givePermissionTo('detail-pemeliharaan_aset');
        $roleAdmin->givePermissionTo('edit-pemeliharaan_aset');
        $roleAdmin->givePermissionTo('hapus-pemeliharaan_aset');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-penghapusan_aset');
        $roleAdmin->givePermissionTo('tambah-penghapusan_aset');
        $roleAdmin->givePermissionTo('detail-penghapusan_aset');
        $roleAdmin->givePermissionTo('edit-penghapusan_aset');
        $roleAdmin->givePermissionTo('hapus-penghapusan_aset');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-asal_perolehan');
        $roleAdmin->givePermissionTo('tambah-asal_perolehan');
        $roleAdmin->givePermissionTo('detail-asal_perolehan');
        $roleAdmin->givePermissionTo('edit-asal_perolehan');
        $roleAdmin->givePermissionTo('hapus-asal_perolehan');
        
        
        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-peminjam');
        $roleAdmin->givePermissionTo('tambah-peminjam');
        $roleAdmin->givePermissionTo('detail-peminjam');
        $roleAdmin->givePermissionTo('edit-peminjam');
        $roleAdmin->givePermissionTo('hapus-peminjam');
        

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-user');
        $roleAdmin->givePermissionTo('tambah-user');
        $roleAdmin->givePermissionTo('detail-user');
        $roleAdmin->givePermissionTo('edit-user');
        $roleAdmin->givePermissionTo('hapus-user');


        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-role');
        $roleAdmin->givePermissionTo('tambah-role');
        $roleAdmin->givePermissionTo('detail-role');
        $roleAdmin->givePermissionTo('edit-role');
        $roleAdmin->givePermissionTo('hapus-role');
        
        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-laporan-peminjam');
        $roleAdmin->givePermissionTo('cetak-laporan-peminjam');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-laporan-aset_kendaraan');
        $roleAdmin->givePermissionTo('cetak-laporan-aset_kendaraan');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-laporan-aset_elektronik');
        $roleAdmin->givePermissionTo('cetak-laporan-aset_elektronik');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-laporan-aset_perabot_kantor');
        $roleAdmin->givePermissionTo('cetak-laporan-aset_perabot_kantor');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-laporan-peminjaman_aset');
        $roleAdmin->givePermissionTo('cetak-laporan-peminjaman_aset');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-laporan-penempatan_aset');
        $roleAdmin->givePermissionTo('cetak-laporan-penempatan_aset');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-laporan-mutasi_aset');
        $roleAdmin->givePermissionTo('cetak-laporan-mutasi_aset');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-laporan-pemeliharaan_aset');
        $roleAdmin->givePermissionTo('cetak-laporan-pemeliharaan_aset');

        $roleAdmin = Role::findByName('Admin');
        $roleAdmin->givePermissionTo('lihat-laporan-penghapusan_aset');
        $roleAdmin->givePermissionTo('cetak-laporan-penghapusan_aset');

    }
}
