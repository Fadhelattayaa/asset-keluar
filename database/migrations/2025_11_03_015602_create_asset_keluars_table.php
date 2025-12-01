<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
   public function up()
{
    Schema::create('asset_keluars', function (Blueprint $table) {
        $table->id();
        $table->foreignId('peminjam_id')->nullable()->constrained('peminjams')->onDelete('cascade');
        $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
        $table->string('titik_koordinat')->nullable();
        $table->string('foto')->nullable();
        $table->date('tanggal_mulai');
        $table->date('tanggal_berakhir')->nullable();
        $table->enum('keterangan', ['dihibahkan', 'peminjaman', 'penempatan', 'dikembalikan']);
        $table->string('catatan')->nullable();
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('asset_keluars');
    }
};
