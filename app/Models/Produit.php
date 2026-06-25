<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Models\CodeBarre;
use App\Models\MouvementStock;
use App\Models\Scan;

class Produit extends Model
{
    protected $table = 'produit'; // ← OBLIGATOIRE

    protected $fillable = [
        'reference', 'nom', 'description', 'prix',
        'quantite', 'seuil_alerte', 'categorie_id', 'fournisseur_id'
    ];

    protected $casts = [
        'prix'         => 'decimal:2',
        'quantite'     => 'integer',
        'seuil_alerte' => 'integer',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }

    public function codesBarre()
    {
        return $this->hasMany(CodeBarre::class, 'produit_id');
    }

    public function mouvementsStock()
    {
        return $this->hasMany(MouvementStock::class, 'produit_id');
    }

    public function scans()
    {
        return $this->hasMany(Scan::class, 'produit_id');
    }

    public function estEnRupture(): bool
    {
        return $this->quantite <= $this->seuil_alerte;
    }
}