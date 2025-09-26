<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produit';
    protected $primaryKey = 'id_produit';
    public $timestamps = false;
    
    protected $fillable = [
        'nom',
        'description',
        'prix',
        'stock',
        'categorie',
        'image'
    ];
    
    protected $casts = [
        'prix' => 'decimal:2',
        'stock' => 'integer'
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'categorie', 'category_id');
    }
}
