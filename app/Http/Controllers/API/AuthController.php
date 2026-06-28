<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Utilisateur;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponse;

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'login'        => 'required|string',
            'mot_de_passe' => 'required|string',
        ]);

        // Cherche sans aucune relation
        $u = Utilisateur::where('login', $request->login)->first();

        if (!$u) {
            return $this->error('Identifiant ou mot de passe incorrect.', 401);
        }

        if (!Hash::check($request->mot_de_passe, $u->mot_de_passe)) {
            return $this->error('Identifiant ou mot de passe incorrect.', 401);
        }

        if (!$u->actif) {
            return $this->error('Compte désactivé.', 403);
        }

        $u->tokens()->delete();
        $token = $u->createToken('auth-token')->plainTextToken;

        // Charge le rôle directement — sans passer par une relation
        $role = Role::select('id','nom')->find($u->role_id);

        return $this->success([
            'token'      => $token,
            'token_type' => 'Bearer',
            'utilisateur' => [
                'id'    => $u->id,
                'nom'   => $u->nom,
                'prenom'=> $u->prenom,
                'login' => $u->login,
                'actif' => $u->actif,
                'role'  => $role?->nom,
            ],
        ], 'Connexion réussie.');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return $this->success(null, 'Déconnexion réussie.');
    }

    public function me(Request $request): JsonResponse
    {
        $u    = $request->user();
        $role = Role::select('id','nom')->find($u->role_id);

        return $this->success([
            'id'    => $u->id,
            'nom'   => $u->nom,
            'prenom'=> $u->prenom,
            'login' => $u->login,
            'actif' => $u->actif,
            'role'  => $role?->nom,
        ]);
    }
}