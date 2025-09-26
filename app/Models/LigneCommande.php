<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{
    protected $table = 'LigneCommande';
    protected $primaryKey = 'id_ligne';
    public $timestamps = false;
    
    protected $fillable = [
        'order_id',
        'id_produit',
        'quantite',
        'prix_unitaire'
    ];
    
    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'decimal:2'
    ];
    
    public function commande()
    {
        return $this->belongsTo(Commande::class, 'order_id', 'order_id');
    }
    
    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit', 'id_produit');
    }
}
