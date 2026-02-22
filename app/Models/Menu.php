<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';
    protected $primaryKey = 'kode_menu';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_menu',
        'nama_menu',
        'kategori',
        'harga',
        'stok',
    ];

    // Disable timestamps if the legacy table doesn't have them
    public $timestamps = false;

    public function menuBahan()
    {
        return $this->hasMany(MenuBahanBaku::class, 'menu_id', 'kode_menu');
    }
}
