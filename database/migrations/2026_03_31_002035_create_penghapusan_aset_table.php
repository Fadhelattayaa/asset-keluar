<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penghapusan_aset', function (Blueprint $table) {
            $table->id();

            // nomor penghapusan
            $table->string('no_penghapusan')->unique();

            // jenis aset
            $table->string('jenis_aset');

            // kode aset
            $table->string('kode_aset');

            // nama aset
            $table->string('nama_aset');

            // tanggal penghapusan
            $table->date('tanggal_penghapusan');

            // metode penghapusan
            $table->string('metode_penghapusan');

            // alasan penghapusan
            $table->string('alasan_penghapusan');

            // keterangan
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghapusan_aset');
    }
};