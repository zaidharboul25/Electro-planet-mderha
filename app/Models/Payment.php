<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'Payment';
    protected $primaryKey = 'payment_id';
    public $timestamps = false;
    
    protected $fillable = [
        'order_id',
        'payment_method',
        'status',
        'amount',
        'transaction_id',
        'paid_at',
        'refund_reason',
        'refund_amount',
        'refunded_at'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'refund_amount' => 'decimal:2',
        'refunded_at' => 'datetime'
    ];
    
    public function commande()
    {
        return $this->belongsTo(Commande::class, 'order_id', 'order_id');
    }
}
