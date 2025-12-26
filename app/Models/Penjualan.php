<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Penjualan extends Model
{
    protected $table = 'penjualan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'no_struk',
        'user_id',
        'shift_id',
        'tanggal',
        'total',
        'payment_method_id',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function items()
    {
        return $this->hasMany(PenjualanItem::class);
    }
}
