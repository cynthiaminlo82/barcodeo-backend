<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Role;
use App\Models\MouvementStock;
use App\Models\Scan;
use App\Models\Impression;

class Utilisateur extends Authenticatable
{
    protected $table = 'utilisateur'; // ← OBLIGATOIRE

    protected $fillable = [
        'nom', 'prenom', 'login', 'mot_de_passe', 'actif', 'role_id'
    ];

    protected $hidden = ['mot_de_passe'];

    protected $casts = ['actif' => 'boolean'];

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function mouvementsStock()
    {
        return $this->hasMany(MouvementStock::class, 'utilisateur_id');
    }

    public function scans()
    {
        return $this->hasMany(Scan::class, 'utilisateur_id');
    }

    public function impressions()
    {
        return $this->hasMany(Impression::class, 'utilisateur_id');
    }
}