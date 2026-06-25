<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produit;
use App\Models\Utilisateur;

class Scan extends Model
{
    protected $table = 'scan'; // ← OBLIGATOIRE

    protected $fillable = [
        'source', 'date_scan', 'produit_id', 'utilisateur_id'
    ];

    protected $casts = ['date_scan' => 'datetime'];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }
}