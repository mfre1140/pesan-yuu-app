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
        Schema::table('meja', function (Blueprint $table) {
            $table->dropPrimary('kode_meja');
            $table->renameColumn('kode_meja', 'no_meja');
            $table->integer('no_meja')->change();
            $table->primary('no_meja');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meja', function (Blueprint $table) {
            $table->dropPrimary('no_meja');
            $table->renameColumn('no_meja', 'kode_meja');
            $table->string('kode_meja', 3)->change();
            $table->primary('kode_meja');
        });
    }
};
