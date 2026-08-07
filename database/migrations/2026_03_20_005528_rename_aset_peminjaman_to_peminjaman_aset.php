<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

class RenameAsetPeminjamanToPeminjamanAset extends Migration
{
    public function up()
    {
        Schema::rename('aset_peminjaman', 'peminjaman_aset');
    }

    public function down()
    {
        Schema::rename('peminjaman_aset', 'aset_peminjaman');
    }
}
