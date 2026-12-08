<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel user sesuai PDM
        Schema::create('user', function (Blueprint $table) {
            $table->increments('user_id');
            $table->string('user_username', 50)->unique();
            $table->string('user_password', 255); // 255 karena menyimpan hash bcrypt
            $table->string('user_fullname', 100);
            $table->string('user_email', 50)->unique();
            $table->char('user_nohp', 13);
            $table->string('user_alamat', 200);
            $table->string('user_profil_url', 255)->default('images/placeholder-profil.svg');
            $table->enum('user_level', ['Admin', 'Pengguna'])->default('Pengguna');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedInteger('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('user');
    }
};
