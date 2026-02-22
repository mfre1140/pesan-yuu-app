<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaPemesanan extends Model
{
    protected $table = 'Nota_Pemesanan';
    protected $primaryKey = 'no_nota';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'no_nota',
        'tanggal',
        'nama_pelanggan',
        'no_meja',
        'total_harga',
        'status_pembayaran',
    ];

    public $timestamps = false; // Legacy doesn't have timestamps

    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class, 'no_nota', 'no_nota');
    }
}
