<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('register');
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->string('merk')->nullable();
            $table->string('model_type')->nullable();
            $table->enum('kondisi', ['baik', 'kurang baik', 'rusak berat'])->default('baik');
            $table->string('bahan')->nullable();
            $table->foreignId('asal_perolehan_id')->constrained('asal_perolehans')->onDelete('cascade');
            $table->enum('keterangan', ['tersedia','dihibahkan', 'peminjaman', 'penempatan', 'dikembalikan'])->default('tersedia');
            $table->date('tanggal_perolehan')->nullable();

            // 🔹 Tambahan kolom untuk kendaraan
            $table->string('no_rangka')->nullable();
            $table->string('no_mesin')->nullable();
            $table->string('no_polisi')->nullable();
            $table->string('no_bpkb')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
