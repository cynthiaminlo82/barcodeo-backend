<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FournisseurController extends Controller
{
    // GET /api/fournisseurs → liste tous les fournisseurs
    public function index(): JsonResponse
    {
        $fournisseurs = Fournisseur::all();
        return response()->json($fournisseurs, 200);
    }

    // POST /api/fournisseurs → crée un fournisseur
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nom'       => 'required|string|max:150',
            'contact'   => 'nullable|string|max:100',
            'telephone' => 'nullable|string|max:30',
            'email'     => 'nullable|email|max:150',
            'adresse'   => 'nullable|string|max:255',
        ]);

        $fournisseur = Fournisseur::create($request->only([
            'nom', 'contact', 'telephone', 'email', 'adresse'
        ]));
        return response()->json($fournisseur, 201);
    }

    // GET /api/fournisseurs/1 → détail d'un fournisseur avec ses produits
    public function show(string $id): JsonResponse
    {
        $fournisseur = Fournisseur::with('produits')->findOrFail($id);
        return response()->json($fournisseur, 200);
    }

    // PUT /api/fournisseurs/1 → modifie un fournisseur
    public function update(Request $request, string $id): JsonResponse
    {
        $fournisseur = Fournisseur::findOrFail($id);

        $request->validate([
            'nom'       => 'required|string|max:150',
            'contact'   => 'nullable|string|max:100',
            'telephone' => 'nullable|string|max:30',
            'email'     => 'nullable|email|max:150',
            'adresse'   => 'nullable|string|max:255',
        ]);

        $fournisseur->update($request->only([
            'nom', 'contact', 'telephone', 'email', 'adresse'
        ]));
        return response()->json($fournisseur, 200);
    }

    // DELETE /api/fournisseurs/1 → supprime un fournisseur
    public function destroy(string $id): JsonResponse
    {
        $fournisseur = Fournisseur::findOrFail($id);
        $fournisseur->delete();
        return response()->json(['message' => 'Fournisseur supprimé avec succès.'], 200);
    }
}