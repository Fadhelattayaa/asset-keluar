<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aset_perabot_kantor', function (Blueprint $table) {
            $table->renameColumn('nama_meubelair', 'nama_perabot');
            $table->renameColumn('jenis_meubelair', 'jenis_perabot');
        });
    }

    public function down(): void
    {
        Schema::table('aset_perabot_kantor', function (Blueprint $table) {
            $table->renameColumn('nama_perabot', 'nama_meubelair');
            $table->renameColumn('jenis_perabot', 'jenis_meubelair');
        });
    }
};