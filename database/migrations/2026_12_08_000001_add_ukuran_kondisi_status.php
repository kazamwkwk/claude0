<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['ukuran_pakaian' => ['S', 'M', 'L', 'XL', 'All Size'], 'kondisi_barang' => ['Seperti Baru', 'Sangat Baik', 'Baik', 'Ada Minus']] as $tabel => $daftar) {
            Schema::create($tabel, function (Blueprint $table) use ($tabel) {
                $table->increments($tabel.'_id');
                $table->string($tabel.'_nama', 50)->unique();
            });

            DB::table($tabel)->insert(array_map(fn ($nama) => [$tabel.'_nama' => $nama], $daftar));
        }

        Schema::table('pakaian', function (Blueprint $table) {
            $table->unsignedInteger('pakaian_ukuran_pakaian_id')->nullable();
            $table->unsignedInteger('pakaian_kondisi_barang_id')->nullable();
            $table->foreign('pakaian_ukuran_pakaian_id')->references('ukuran_pakaian_id')->on('ukuran_pakaian')->restrictOnDelete();
            $table->foreign('pakaian_kondisi_barang_id')->references('kondisi_barang_id')->on('kondisi_barang')->restrictOnDelete();
        });

        Schema::table('pembelian', function (Blueprint $table) {
            $table->string('pembelian_status', 30)->default('Menunggu Konfirmasi');
        });
    }

    public function down(): void
    {
        Schema::table('pembelian', fn (Blueprint $table) => $table->dropColumn('pembelian_status'));

        Schema::table('pakaian', function (Blueprint $table) {
            $table->dropForeign(['pakaian_ukuran_pakaian_id']);
            $table->dropForeign(['pakaian_kondisi_barang_id']);
            $table->dropColumn(['pakaian_ukuran_pakaian_id', 'pakaian_kondisi_barang_id']);
        });

        Schema::dropIfExists('ukuran_pakaian');
        Schema::dropIfExists('kondisi_barang');
    }
};
