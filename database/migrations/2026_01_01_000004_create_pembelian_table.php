<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelian', function (Blueprint $table) {
            $table->increments('pembelian_id');
            $table->unsignedInteger('pembelian_user_id');
            $table->unsignedInteger('pembelian_metode_pembayaran_id');
            $table->timestamp('pembelian_tanggal')->useCurrent();
            $table->unsignedInteger('pembelian_total_harga');

            $table->foreign('pembelian_user_id')
                ->references('user_id')->on('user')
                ->cascadeOnDelete();
            $table->foreign('pembelian_metode_pembayaran_id')
                ->references('metode_pembayaran_id')->on('metode_pembayaran')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
