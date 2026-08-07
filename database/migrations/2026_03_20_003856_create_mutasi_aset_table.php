<?php 

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mutasi_aset', function (Blueprint $table) {
            $table->id();

            // nomor mutasi
            $table->string('no_mutasi')->unique();

            // jenis aset
            $table->string('jenis_aset');

            // kode aset
            $table->string('kode_aset');

            // nama aset
            $table->string('nama_aset');

            // lokasi lama
            $table->string('lokasi_lama');

            // lokasi baru
            $table->string('lokasi_baru');

            // tanggal mutasi
            $table->date('tanggal_mutasi');

            // keterangan
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_aset');
    }
};