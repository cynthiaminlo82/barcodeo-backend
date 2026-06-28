<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    protected $table    = 'scan';
    protected $fillable = ['source','date_scan','produit_id','utilisateur_id'];
    protected $casts    = ['date_scan' => 'datetime'];
    // Aucune relation
}