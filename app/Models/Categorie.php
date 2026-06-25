<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produit;

class Categorie extends Model
{
    protected $table = 'categorie'; // ← OBLIGATOIRE

    protected $fillable = ['nom', 'description'];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'categorie_id');
    }
}