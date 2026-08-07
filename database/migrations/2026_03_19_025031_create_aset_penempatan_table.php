<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('aset_penempatan', function (Blueprint $table) {
            $table->id();

            // nomor penempatan
            $table->string('no_penempatan')->unique();

            // jenis aset
            $table->string('jenis_aset');

            // kode aset
            $table->string('kode_aset');

            // nama aset
            $table->string('nama_aset');

            // lokasi penempatan
            $table->string('lokasi');

            // tanggal penempatan
            $table->date('tanggal_penempatan');

            // keterangan
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset_penempatan');
    }
};