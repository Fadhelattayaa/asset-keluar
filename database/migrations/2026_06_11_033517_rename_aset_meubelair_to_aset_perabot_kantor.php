<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('aset_meubelair', 'aset_perabot_kantor');
    }

    public function down(): void
    {
        Schema::rename('aset_perabot_kantor', 'aset_meubelair');
    }
};