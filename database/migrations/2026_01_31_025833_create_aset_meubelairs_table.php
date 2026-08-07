<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('aset_meubelairs', function (Blueprint $table) {
            $table->id();

            $table->string('kode_aset')->unique();
            $table->string('nama_meubelair');
            $table->string('jenis_meubelair')->nullable(); // meja, kursi, lemari, dll
            $table->string('merek')->nullable();
            $table->string('bahan')->nullable(); // kayu, besi, plastik, dll
            $table->integer('jumlah')->default(1);
            $table->string('lokasi')->nullable();         
            $table->foreignId('asal_perolehan_id')->constrained('asal_perolehans')->onDelete('cascade');
            $table->date('tanggal_perolehan')->nullable();
            $table->enum('kondisi', ['Baik', 'Kurang baik', 'Rusak berat'])->default('Baik');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset_meubelairs');
    }
};
