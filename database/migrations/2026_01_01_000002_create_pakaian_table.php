<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pakaian', function (Blueprint $table) {
            $table->increments('pakaian_id');
            $table->unsignedInteger('pakaian_kategori_pakaian_id');
            $table->string('pakaian_nama', 50);
            $table->unsignedInteger('pakaian_harga');
            $table->unsignedInteger('pakaian_stok');
            $table->string('pakaian_gambar_url', 255)->default('images/placeholder-pakaian.svg');

            $table->foreign('pakaian_kategori_pakaian_id')
                ->references('kategori_pakaian_id')->on('kategori_pakaian')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pakaian');
    }
};
