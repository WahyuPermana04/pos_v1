<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiStok extends Model
{
    protected $table = 'mutasi_stok';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'product_id',
        'tipe',
        'qty',
        'stok_sebelum',
        'stok_sesudah',
        'harga_modal',
        'sumber',
        'ref_id',
        'user_id',
        'keterangan',
        'tanggal',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
