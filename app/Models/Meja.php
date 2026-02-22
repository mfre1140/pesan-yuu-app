<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    protected $table = 'Meja';
    protected $primaryKey = 'no_meja';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'no_meja',
        'kapasitas',
        'status',
    ];

    // Disable timestamps if the legacy table doesn't have them
    public $timestamps = false;
}
