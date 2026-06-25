<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Utilisateur;

class Role extends Model
{
    protected $table = 'role'; // ← OBLIGATOIRE

    protected $fillable = ['nom', 'description'];

    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class, 'role_id');
    }
}