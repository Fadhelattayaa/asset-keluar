<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('aset_kendaraans', 'aset_kendaraan');
    }

    public function down(): void
    {
        Schema::rename('aset_kendaraan', 'aset_kendaraans');
    }

};
