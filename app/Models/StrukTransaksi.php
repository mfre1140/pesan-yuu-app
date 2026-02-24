<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrukTransaksi extends Model
{
    protected $table = 'Struk_Transaksi';

    protected $fillable = [
        'no_nota',
        'total_harga',
        'metode_pembayaran',
        'uang_dibayar',
        'tanggal_transaksi',
        'kembalian',
        'pegawai',
    ];

    // Disable timestamps if the legacy table doesn't have them
    public $timestamps = false;

    public function notaPemesanan()
    {
        return $this->belongsTo(NotaPemesanan::class, 'no_nota', 'no_nota');
    }
}
