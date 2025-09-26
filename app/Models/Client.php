<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Client extends Authenticatable
{
    protected $table = 'client';
    protected $primaryKey = 'id_client';
    public $timestamps = false;
    
    protected $fillable = [
        'nom',
        'prenom', 
        'email',
        'telephone',
        'adresse',
        'mot_de_passe'
    ];
    
    protected $hidden = [
        'mot_de_passe'
    ];
    
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }
    
    public function commandes()
    {
        return $this->hasMany(Commande::class, 'customer_id', 'id_client');
    }
}
