<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        // Pas de with() — juste les colonnes de la table
        return $this->success(
            Categorie::select('id','nom','description','created_at')->get(),
            'Liste des catégories.'
        );
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nom'         => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);
        $c = Categorie::create($request->only(['nom','description']));
        return $this->created($c, 'Catégorie créée avec succès.');
    }

    public function show(string $id): JsonResponse
    {
        $categorie = Categorie::findOrFail($id);

        // On charge les produits via une requête directe — pas de relation
        $produits = \App\Models\Produit::select('id','nom','reference','prix','quantite')
                                       ->where('categorie_id', $id)
                                       ->get();

        return $this->success([
            'id'          => $categorie->id,
            'nom'         => $categorie->nom,
            'description' => $categorie->description,
            'produits'    => $produits,
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $c = Categorie::findOrFail($id);
        $request->validate([
            'nom'         => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);
        $c->update($request->only(['nom','description']));
        return $this->success($c, 'Catégorie modifiée avec succès.');
    }

    public function destroy(string $id): JsonResponse
    {
        Categorie::findOrFail($id)->delete();
        return $this->success(null, 'Catégorie supprimée avec succès.');
    }
}