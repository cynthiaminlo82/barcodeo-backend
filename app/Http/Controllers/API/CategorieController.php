<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategorieController extends Controller
{
    // GET /api/categories → liste toutes les catégories
    public function index(): JsonResponse
    {
        $categories = Categorie::all();
        return response()->json($categories, 200);
    }

    // POST /api/categories → crée une catégorie
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nom'         => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        $categorie = Categorie::create($request->only(['nom', 'description']));
        return response()->json($categorie, 201);
    }

    // GET /api/categories/1 → détail d'une catégorie
    public function show(string $id): JsonResponse
    {
        // with('produits') charge aussi les produits de cette catégorie
        $categorie = Categorie::with('produits')->findOrFail($id);
        return response()->json($categorie, 200);
    }

    // PUT /api/categories/1 → modifie une catégorie
    public function update(Request $request, string $id): JsonResponse
    {
        $categorie = Categorie::findOrFail($id);

        $request->validate([
            'nom'         => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        $categorie->update($request->only(['nom', 'description']));
        return response()->json($categorie, 200);
    }

    // DELETE /api/categories/1 → supprime une catégorie
    public function destroy(string $id): JsonResponse
    {
        $categorie = Categorie::findOrFail($id);
        $categorie->delete();
        return response()->json(['message' => 'Catégorie supprimée avec succès.'], 200);
    }
}