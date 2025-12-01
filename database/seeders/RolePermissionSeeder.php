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
        Permission::create(['name'=> 'lihat-asset']);
        Permission::create(['name'=> 'tambah-asset']);
        Permission::create(['name'=> 'export-asset']);
        Permission::create(['name'=> 'detail-asset']);
        Permission::create(['name'=> 'edit-asset']);
        Permission::create(['name'=> 'hapus-asset']);

        Permission::create(['name'=> 'lihat-asset_keluar']);
        Permission::create(['name'=> 'tambah-asset_keluar']);
        Permission::create(['name'=> 'lihat-lokasi-asset_keluar']);
        Permission::create(['name'=> 'detail-asset_keluar']);
        Permission::create(['name'=> 'edit-asset_keluar']);
        Permission::create(['name'=> 'hapus-asset_keluar']);
        
        Permission::create(['name'=> 'lihat-barang']);
        Permission::create(['name'=> 'tambah-barang']);
        Permission::create(['name'=> 'detail-barang']);
        Permission::create(['name'=> 'edit-barang']);
        Permission::create(['name'=> 'hapus-barang']);
        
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
        Permission::create(['name'=> 'edit-role']);
        Permission::create(['name'=> 'hapus-role']);

        Role::create(['name'=> 'Superadmin']);

        $roleSuperadmin = Role::findByName('Superadmin');
        $roleSuperadmin->givePermissionTo('lihat-asset');
        $roleSuperadmin->givePermissionTo('export-asset');
        $roleSuperadmin->givePermissionTo('tambah-asset');
        $roleSuperadmin->givePermissionTo('detail-asset');
        $roleSuperadmin->givePermissionTo('edit-asset');
        $roleSuperadmin->givePermissionTo('hapus-asset');
        
        $roleSuperadmin = Role::findByName('Superadmin');
        $roleSuperadmin->givePermissionTo('lihat-asset_keluar');
        $roleSuperadmin->givePermissionTo('tambah-asset_keluar');
        $roleSuperadmin->givePermissionTo('lihat-lokasi-asset_keluar');
        $roleSuperadmin->givePermissionTo('detail-asset_keluar');
        $roleSuperadmin->givePermissionTo('edit-asset_keluar');
        $roleSuperadmin->givePermissionTo('hapus-asset_keluar');
        
        $roleSuperadmin = Role::findByName('Superadmin');
        $roleSuperadmin->givePermissionTo('lihat-barang');
        $roleSuperadmin->givePermissionTo('tambah-barang');
        $roleSuperadmin->givePermissionTo('detail-barang');
        $roleSuperadmin->givePermissionTo('edit-barang');
        $roleSuperadmin->givePermissionTo('hapus-barang');
        
        $roleSuperadmin = Role::findByName('Superadmin');
        $roleSuperadmin->givePermissionTo('lihat-asal_perolehan');
        $roleSuperadmin->givePermissionTo('tambah-asal_perolehan');
        $roleSuperadmin->givePermissionTo('detail-asal_perolehan');
        $roleSuperadmin->givePermissionTo('edit-asal_perolehan');
        $roleSuperadmin->givePermissionTo('hapus-asal_perolehan');
        
        
        $roleSuperadmin = Role::findByName('Superadmin');
        $roleSuperadmin->givePermissionTo('lihat-peminjam');
        $roleSuperadmin->givePermissionTo('tambah-peminjam');
        $roleSuperadmin->givePermissionTo('detail-peminjam');
        $roleSuperadmin->givePermissionTo('edit-peminjam');
        $roleSuperadmin->givePermissionTo('hapus-peminjam');
        
        
        $roleSuperadmin = Role::findByName('Superadmin');
        $roleSuperadmin->givePermissionTo('lihat-user');
        $roleSuperadmin->givePermissionTo('tambah-user');
        $roleSuperadmin->givePermissionTo('detail-user');
        $roleSuperadmin->givePermissionTo('edit-user');
        $roleSuperadmin->givePermissionTo('hapus-user');
        

        $roleSuperadmin = Role::findByName('Superadmin');
        $roleSuperadmin->givePermissionTo('lihat-role');
        $roleSuperadmin->givePermissionTo('tambah-role');
        $roleSuperadmin->givePermissionTo('edit-role');
        $roleSuperadmin->givePermissionTo('hapus-role');
        
    }
}
