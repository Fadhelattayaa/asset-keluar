<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('aset_meubelairs', 'aset_meubelair');
    }

    public function down(): void
    {
        Schema::rename('aset_meubelair', 'aset_meubelairs');
    }

};
