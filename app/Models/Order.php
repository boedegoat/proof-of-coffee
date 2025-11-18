<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pickup_option',
        'pickup_at',
        'pickup_label',
        'status',
        'payment_method',
        'transaction_hash',
        'poc_burn_tx_hash',
        'poc_mint_tx_hash',
        'payment_proof',
        'crypto_asset',
        'network',
        'subtotal_cents',
        'total_cents',
        'points_spent',
        'points_earned',
    ];

    protected $casts = [
        'pickup_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
