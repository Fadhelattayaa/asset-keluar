<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE peminjaman_aset
            MODIFY COLUMN status ENUM(
                'Menunggu',
                'Disetujui',
                'Ditolak',
                'Selesai'
            ) DEFAULT 'Menunggu'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE peminjaman_aset
            MODIFY COLUMN status ENUM(
                'Dipinjam',
                'Dikembalikan'
            ) DEFAULT 'Dipinjam'
        ");
    }
};