<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CodeBarre;
use App\Models\Utilisateur;

class Impression extends Model
{
    protected $table = 'impression'; // ← OBLIGATOIRE

    protected $fillable = [
        'nombre', 'taille', 'couleur',
        'date_impression', 'code_barre_id', 'utilisateur_id'
    ];

    protected $casts = [
        'date_impression' => 'datetime',
        'nombre'          => 'integer',
    ];

    public function codeBarre()
    {
        return $this->belongsTo(CodeBarre::class, 'code_barre_id');
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }
}