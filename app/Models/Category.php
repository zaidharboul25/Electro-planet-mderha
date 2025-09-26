<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category';
    protected $primaryKey = 'category_id';
    public $timestamps = false;
    
    protected $fillable = [
        'name',
        'parent_id'
    ];
    
    public function produits()
    {
        return $this->hasMany(Produit::class, 'categorie', 'category_id');
    }
    
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'category_id');
    }
    
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'category_id');
    }
}
