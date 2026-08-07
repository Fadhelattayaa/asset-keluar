<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::rename('aset_penempatan', 'penempatan_aset');
    }

    public function down()
    {
        Schema::rename('penempatan_aset', 'aset_penempatan');
    }
};