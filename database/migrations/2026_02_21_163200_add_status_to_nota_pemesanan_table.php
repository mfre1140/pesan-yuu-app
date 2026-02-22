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
        Schema::table('Nota_Pemesanan', function (Blueprint $table) {
            if (!Schema::hasColumn('Nota_Pemesanan', 'status')) {
                $table->enum('status', ['Belum Dibayar', 'Dibayar'])->default('Belum Dibayar')->after('tanggal_pesanan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Nota_Pemesanan', function (Blueprint $table) {
            if (Schema::hasColumn('Nota_Pemesanan', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
