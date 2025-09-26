<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $table = 'Commande';
    protected $primaryKey = 'order_id';
    public $timestamps = true;
    const CREATED_AT = 'placed_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'order_number',
        'customer_id',
        'statut',
        'subtotal',
        'tax',
        'shipping_cost',
        'discount_total',
        'grand_total'
    ];
    
    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'placed_at' => 'datetime'
    ];
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'customer_id', 'id_client');
    }
    
    public function lignesCommande()
    {
        return $this->hasMany(LigneCommande::class, 'order_id', 'order_id');
    }
    
    public function payments()
    {
        return $this->hasMany(Payment::class, 'order_id', 'order_id');
    }
}
