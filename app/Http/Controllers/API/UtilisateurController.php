<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use App\Models\Role;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        // Charge les utilisateurs SANS aucune relation
        $utilisateurs = Utilisateur::select(
            'id','nom','prenom','login','actif','role_id','created_at'
        )->get();

        // Enrichit manuellement avec le rôle
        $data = $utilisateurs->map(function ($u) {
            $role = Role::select('id','nom')->find($u->role_id);
            return [
                'id'         => $u->id,
                'nom'        => $u->nom,
                'prenom'     => $u->prenom,
                'login'      => $u->login,
                'actif'      => $u->actif,
                'role_id'    => $u->role_id,
                'role'       => $role ? ['id'=>$role->id,'nom'=>$role->nom] : null,
                'created_at' => $u->created_at,
            ];
        });

        return $this->success($data, 'Liste des utilisateurs.');
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nom'          => 'required|string|max:100',
            'prenom'       => 'nullable|string|max:100',
            'login'        => 'required|string|max:100|unique:utilisateur,login',
            'mot_de_passe' => 'required|string|min:6',
            'role_id'      => 'required|exists:role,id',
            'actif'        => 'nullable|boolean',
        ]);

        $u = Utilisateur::create([
            'nom'          => $request->nom,
            'prenom'       => $request->prenom,
            'login'        => $request->login,
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'role_id'      => $request->role_id,
            'actif'        => $request->actif ?? true,
        ]);

        $role = Role::select('id','nom')->find($u->role_id);

        return $this->created([
            'id'     => $u->id,
            'nom'    => $u->nom,
            'prenom' => $u->prenom,
            'login'  => $u->login,
            'actif'  => $u->actif,
            'role'   => $role ? ['id'=>$role->id,'nom'=>$role->nom] : null,
        ], 'Utilisateur créé avec succès.');
    }

    public function show(string $id): JsonResponse
    {
        $u    = Utilisateur::select('id','nom','prenom','login','actif','role_id','created_at')->findOrFail($id);
        $role = Role::select('id','nom')->find($u->role_id);

        return $this->success([
            'id'     => $u->id,
            'nom'    => $u->nom,
            'prenom' => $u->prenom,
            'login'  => $u->login,
            'actif'  => $u->actif,
            'role'   => $role ? ['id'=>$role->id,'nom'=>$role->nom] : null,
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $u = Utilisateur::findOrFail($id);
        $request->validate([
            'nom'     => 'required|string|max:100',
            'prenom'  => 'nullable|string|max:100',
            'login'   => 'required|string|max:100|unique:utilisateur,login,'.$id,
            'role_id' => 'required|exists:role,id',
            'actif'   => 'nullable|boolean',
        ]);

        $donnees = $request->only(['nom','prenom','login','role_id','actif']);
        if ($request->filled('mot_de_passe')) {
            $request->validate(['mot_de_passe' => 'string|min:6']);
            $donnees['mot_de_passe'] = Hash::make($request->mot_de_passe);
        }

        $u->update($donnees);
        $role = Role::select('id','nom')->find($u->role_id);

        return $this->success([
            'id'     => $u->id,
            'nom'    => $u->nom,
            'login'  => $u->login,
            'actif'  => $u->actif,
            'role'   => $role ? ['id'=>$role->id,'nom'=>$role->nom] : null,
        ], 'Utilisateur modifié.');
    }

    public function destroy(string $id): JsonResponse
    {
        Utilisateur::findOrFail($id)->delete();
        return $this->success(null, 'Utilisateur supprimé.');
    }
}