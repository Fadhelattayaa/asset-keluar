<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemeliharaan_aset', function (Blueprint $table) {
            $table->id();

            // nomor pemeliharaan
            $table->string('no_pemeliharaan')->unique();

            // jenis aset
            $table->string('jenis_aset');

            // kode aset
            $table->string('kode_aset');

            // nama aset
            $table->string('nama_aset');

            // tanggal pemeliharaan
            $table->date('tanggal_pemeliharaan');

            // jenis pemeliharaan
            $table->string('jenis_pemeliharaan');

            // biaya pemeliharaan
            $table->integer('biaya');

            // keterangan
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeliharaan_aset');
    }
};