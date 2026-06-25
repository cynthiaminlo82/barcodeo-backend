<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produit;
use App\Models\Utilisateur;

class MouvementStock extends Model
{
    protected $table = 'mouvement_stock'; // ← OBLIGATOIRE

    protected $fillable = [
        'type', 'quantite', 'motif',
        'date_mouvement', 'produit_id', 'utilisateur_id'
    ];

    protected $casts = [
        'date_mouvement' => 'datetime',
        'quantite'       => 'integer',
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }
}