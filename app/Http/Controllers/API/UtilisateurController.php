<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    // GET /api/utilisateurs → liste tous les utilisateurs
    public function index(): JsonResponse
    {
        // with('role') charge le rôle de chaque utilisateur
        $utilisateurs = Utilisateur::with('role')->get();
        return response()->json($utilisateurs, 200);
    }

    // POST /api/utilisateurs → crée un utilisateur
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'nullable|string|max:100',
            'login'    => 'required|string|max:100|unique:utilisateur,login',
            'mot_de_passe' => 'required|string|min:6',
            'role_id'  => 'required|exists:role,id',
            'actif'    => 'nullable|boolean',
        ]);

        $utilisateur = Utilisateur::create([
            'nom'          => $request->nom,
            'prenom'       => $request->prenom,
            'login'        => $request->login,
            // Hash::make() hache le mot de passe avant de le stocker
            // Le mot de passe en clair n'est JAMAIS enregistré en base
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'role_id'      => $request->role_id,
            'actif'        => $request->actif ?? true,
        ]);

        $utilisateur->load('role');
        return response()->json($utilisateur, 201);
    }

    // GET /api/utilisateurs/1 → détail d'un utilisateur
    public function show(string $id): JsonResponse
    {
        $utilisateur = Utilisateur::with('role')->findOrFail($id);
        return response()->json($utilisateur, 200);
    }

    // PUT /api/utilisateurs/1 → modifie un utilisateur
    public function update(Request $request, string $id): JsonResponse
    {
        $utilisateur = Utilisateur::findOrFail($id);

        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'nullable|string|max:100',
            'login'    => 'required|string|max:100|unique:utilisateur,login,' . $id,
            'role_id'  => 'required|exists:role,id',
            'actif'    => 'nullable|boolean',
        ]);

        $donnees = $request->only(['nom', 'prenom', 'login', 'role_id', 'actif']);

        // Si un nouveau mot de passe est fourni, on le hache avant de l'enregistrer
        if ($request->filled('mot_de_passe')) {
            $request->validate(['mot_de_passe' => 'string|min:6']);
            $donnees['mot_de_passe'] = Hash::make($request->mot_de_passe);
        }

        $utilisateur->update($donnees);
        $utilisateur->load('role');
        return response()->json($utilisateur, 200);
    }

    // DELETE /api/utilisateurs/1 → supprime un utilisateur
    public function destroy(string $id): JsonResponse
    {
        $utilisateur = Utilisateur::findOrFail($id);
        $utilisateur->delete();
        return response()->json(['message' => 'Utilisateur supprimé avec succès.'], 200);
    }
}