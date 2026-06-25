<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProduitController extends Controller
{
    // GET /api/produits → liste tous les produits
    public function index(): JsonResponse
    {
        $produits = Produit::with(['categorie', 'fournisseur'])->get();

        // On ajoute pour chaque produit si son stock est en rupture
        $produits->transform(function ($produit) {
            $produit->en_rupture = $produit->estEnRupture();
            return $produit;
        });

        return response()->json($produits, 200);
    }

    // POST /api/produits → crée un produit
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'reference'      => 'required|string|max:50|unique:produit,reference',
            'nom'            => 'required|string|max:150',
            'description'    => 'nullable|string',
            'prix'           => 'required|numeric|min:0',
            'quantite'       => 'required|integer|min:0',
            'seuil_alerte'   => 'nullable|integer|min:0',
            'categorie_id'   => 'nullable|exists:categorie,id',
            'fournisseur_id' => 'nullable|exists:fournisseur,id',
        ]);

        $produit = Produit::create($request->only([
            'reference', 'nom', 'description', 'prix',
            'quantite', 'seuil_alerte', 'categorie_id', 'fournisseur_id'
        ]));

        $produit->load(['categorie', 'fournisseur']);
        return response()->json($produit, 201);
    }

    // GET /api/produits/1 → détail d'un produit
    public function show(string $id): JsonResponse
    {
        $produit = Produit::with([
            'categorie',
            'fournisseur',
            'codesBarre',
            'mouvementsStock',
        ])->findOrFail($id);

        $data = $produit->toArray();
        $data['en_rupture'] = $produit->estEnRupture();

        return response()->json($data, 200);
    }

    // PUT /api/produits/1 → modifie un produit
    public function update(Request $request, string $id): JsonResponse
    {
        $produit = Produit::findOrFail($id);

        $request->validate([
            'reference'      => 'required|string|max:50|unique:produit,reference,' . $id,
            'nom'            => 'required|string|max:150',
            'description'    => 'nullable|string',
            'prix'           => 'required|numeric|min:0',
            'quantite'       => 'required|integer|min:0',
            'seuil_alerte'   => 'nullable|integer|min:0',
            'categorie_id'   => 'nullable|exists:categorie,id',
            'fournisseur_id' => 'nullable|exists:fournisseur,id',
        ]);

        $produit->update($request->only([
            'reference', 'nom', 'description', 'prix',
            'quantite', 'seuil_alerte', 'categorie_id', 'fournisseur_id'
        ]));

        $produit->load(['categorie', 'fournisseur']);
        return response()->json($produit, 200);
    }

    // DELETE /api/produits/1 → supprime un produit
    public function destroy(string $id): JsonResponse
    {
        $produit = Produit::findOrFail($id);
        $produit->delete();
        return response()->json(['message' => 'Produit supprimé avec succès.'], 200);
    }
}