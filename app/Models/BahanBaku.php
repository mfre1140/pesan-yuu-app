<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'Bahan_Baku';
    protected $primaryKey = 'kode_bahan_baku';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_bahan_baku',
        'nama_bahan_baku',
        'jumlah',
        'tanggal_restock',
    ];

    // Disable timestamps if the legacy table doesn't have them
    public $timestamps = false;

    public function menuBahan()
    {
        return $this->hasMany(MenuBahanBaku::class, 'bahan_baku_id', 'kode_bahan_baku');
    }
}
