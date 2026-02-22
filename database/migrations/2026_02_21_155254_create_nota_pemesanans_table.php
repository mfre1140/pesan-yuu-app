<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nota_pemesanan', function (Blueprint $table) {
            $table->string('no_nota', 10)->primary();
            $table->date('tanggal')->nullable();
            $table->string('nama_pelanggan', 50)->nullable();
            $table->integer('no_meja')->nullable();
            $table->integer('total_harga')->nullable();
            $table->enum('status_pembayaran', ['Belum Dibayar', 'Dibayar'])->default('Belum Dibayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nota_pemesanan');
    }
};
