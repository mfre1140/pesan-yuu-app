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
        Schema::table('Struk_Transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('Struk_Transaksi', 'uang_dibayar')) {
                $table->integer('uang_dibayar')->nullable()->after('metode_pembayaran');
            }
            if (!Schema::hasColumn('Struk_Transaksi', 'kembalian')) {
                $table->integer('kembalian')->default(0)->after('uang_dibayar');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Struk_Transaksi', function (Blueprint $table) {
            //
        });
    }
};
