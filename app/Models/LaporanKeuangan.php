<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKeuangan extends Model
{
    protected $table = 'Laporan_Keuangan';

    protected $fillable = [
        'tanggal',
        'jenis',
        'jumlah',
        'keterangan',
        'kategori',
    ];

    // Disable timestamps if the legacy table doesn't have them
    public $timestamps = false;
}
