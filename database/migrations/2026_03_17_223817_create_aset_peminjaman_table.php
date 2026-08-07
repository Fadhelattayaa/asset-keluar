<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('aset_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('no_peminjaman');
            // jenis aset
            $table->string('jenis_aset');

            // kode aset
            $table->string('kode_aset');

            // nama aset
            $table->string('nama_aset');

            // relasi peminjam
            $table->foreignId('peminjam_id')->constrained('peminjam')->cascadeOnDelete();

            // tanggal
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable();

            // status
            $table->enum('status', ['Dipinjam', 'Dikembalikan'])->default('Dipinjam');

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset_peminjaman');
    }
};