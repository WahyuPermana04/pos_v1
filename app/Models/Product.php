<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'kode_produk',
        'nama_produk',
        'category_id',
        'harga_modal',
        'harga_jual',
        'stok',
        'stok_minimum',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function mutasi()
    {
        return $this->hasMany(MutasiStok::class);
    }

}
