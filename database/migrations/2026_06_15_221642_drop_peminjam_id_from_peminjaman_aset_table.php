<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman_aset', function (Blueprint $table) {

            // Nama FK sesuai yang terlihat di phpMyAdmin
            $table->dropForeign('aset_peminjaman_peminjam_id_foreign');

            // Hapus kolom
            $table->dropColumn('peminjam_id');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman_aset', function (Blueprint $table) {

            $table->foreignId('peminjam_id')
                ->nullable()
                ->constrained('peminjam');
        });
    }
};