<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeBarre extends Model
{
    protected $table    = 'code_barre';
    protected $fillable = [
        'format','valeur','contenu_qr',
        'date_generation','chemin_image','produit_id',
    ];
    protected $casts = ['date_generation' => 'datetime'];
    // Aucune relation
}