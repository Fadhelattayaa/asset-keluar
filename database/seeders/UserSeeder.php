<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'username' => 'Superadmin',
            'password' => Hash::make('123456'),
            'nama_depan' => 'Super',
            'nama_belakang' => 'admin',
        ]);

        $admin->assignRole('Superadmin');
    }
}
