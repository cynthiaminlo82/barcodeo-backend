<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table    = 'produit';
    protected $fillable = [
        'reference','nom','description','prix',
        'quantite','seuil_alerte','categorie_id','fournisseur_id',
    ];
    protected $casts = [
        'prix'         => 'decimal:2',
        'quantite'     => 'integer',
        'seuil_alerte' => 'integer',
    ];

    public function estEnRupture(): bool
    {
        return $this->quantite <= $this->seuil_alerte;
    }
    // Aucune relation eager — on charge manuellement dans les contrôleurs
}