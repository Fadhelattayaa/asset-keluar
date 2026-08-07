<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::rename('peminjams', 'peminjam');
}

public function down()
{
    Schema::rename('peminjam', 'peminjams');
}
};
