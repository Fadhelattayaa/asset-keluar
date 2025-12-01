<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asal_perolehans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_asal_perolehan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asal_perolehans');
    }
};
