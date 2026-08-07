<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('aset_kendaraans', function (Blueprint $table) {
        $table->id();
        $table->string('kode_aset')->unique();
        $table->string('nama_kendaraan');
        $table->enum('jenis_kendaraan', ['Motor', 'Mobil'])->default('Motor');
        $table->string('merek')->nullable();
        $table->string('nomor_rangka')->nullable();
        $table->string('nomor_mesin')->nullable();
        $table->string('nomor_polisi')->nullable();
        $table->string('nomor_bpkb')->nullable();
        $table->foreignId('asal_perolehan_id')->constrained('asal_perolehans')->onDelete('cascade');
        $table->date('tanggal_perolehan')->nullable();
        $table->enum('kondisi', ['Baik', 'Kurang baik', 'Rusak berat'])->default('Baik');
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_kendaraans');
    }
};
