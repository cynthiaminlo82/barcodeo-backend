<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $table    = 'fournisseur';
    protected $fillable = ['nom','contact','telephone','email','adresse'];
    // Aucune relation — on évite toute boucle
}