<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('username');
        $table->string('password');
        $table->string('nama_depan');
        $table->string('nama_belakang');
        $table->timestamps();
    });
    Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        }); 
}

public function down()
{
    Schema::dropIfExists('users');

    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['username', 'nama_depan', 'nama_belakang']);
    });
}

};