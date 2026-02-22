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
        Schema::create('struk_transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota', 50)->nullable();
            $table->integer('total_harga')->nullable();
            $table->enum('metode_pembayaran', ['Cash', 'QRIS'])->default('Cash');
            $table->datetime('tanggal_transaksi')->nullable();
            $table->integer('kembalian')->nullable();
            $table->string('pegawai', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Struk_Transaksi');
    }
};
