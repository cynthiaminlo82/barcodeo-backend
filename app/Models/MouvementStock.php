<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MouvementStock extends Model
{
    protected $table    = 'mouvement_stock';
    protected $fillable = [
        'type','quantite','motif',
        'date_mouvement','produit_id','utilisateur_id',
    ];
    protected $casts = [
        'date_mouvement' => 'datetime',
        'quantite'       => 'integer',
    ];
    // Aucune relation
}