<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'jam_mulai',
        'jam_selesai',
        'kas_awal',
        'kas_akhir',
        'selisih',
        'status',
        'catatan',
    ];

    public $incrementing = false;
    protected $keyType = 'string';
}

