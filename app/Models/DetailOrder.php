<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailOrder extends Model
{
    protected $table = 'Detail_Order';

    protected $fillable = [
        'no_nota',
        'kode_menu',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public $timestamps = false; // Legacy doesn't have timestamps

    public function notaPemesanan()
    {
        return $this->belongsTo(NotaPemesanan::class, 'no_nota', 'no_nota');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'kode_menu', 'kode_menu');
    }
}
