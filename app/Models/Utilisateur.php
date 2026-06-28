<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens;

    protected $table    = 'utilisateur';
    protected $fillable = ['nom','prenom','login','mot_de_passe','actif','role_id'];
    protected $hidden   = ['mot_de_passe'];
    protected $casts    = ['actif' => 'boolean'];
    // Aucune relation — on charge le rôle manuellement dans les contrôleurs
}