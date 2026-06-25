<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produit;
use App\Models\Impression;

class CodeBarre extends Model
{
    protected $table = 'code_barre'; // ← OBLIGATOIRE

    protected $fillable = [
        'format', 'valeur', 'contenu_qr',
        'date_generation', 'chemin_image', 'produit_id'
    ];

    protected $casts = ['date_generation' => 'datetime'];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }

    public function impressions()
    {
        return $this->hasMany(Impression::class, 'code_barre_id');
    }
}