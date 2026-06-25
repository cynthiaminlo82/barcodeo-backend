<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produit;

class Fournisseur extends Model
{
    protected $table = 'fournisseur'; // ← OBLIGATOIRE

    protected $fillable = [
        'nom', 'contact', 'telephone', 'email', 'adresse'
    ];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'fournisseur_id');
    }
}