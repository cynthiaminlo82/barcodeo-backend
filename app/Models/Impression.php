<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Impression extends Model
{
    protected $table    = 'impression';
    protected $fillable = [
        'nombre','taille','couleur',
        'date_impression','code_barre_id','utilisateur_id',
    ];
    protected $casts = [
        'date_impression' => 'datetime',
        'nombre'          => 'integer',
    ];
    // Aucune relation
}