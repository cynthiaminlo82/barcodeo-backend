<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MouvementStock;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MouvementStockController extends Controller
{
    // GET /api/mouvements → liste tous les mouvements
    public function index(): JsonResponse
    {
        $mouvements = MouvementStock::with(['produit', 'utilisateur'])->get();
        return response()->json($mouvements, 200);
    }

    // POST /api/mouvements → enregistre un mouvement de stock
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'type'           => 'required|in:ENTREE,SORTIE,INVENTAIRE',
            'quantite'       => 'required|integer|min:1',
            'motif'          => 'nullable|string|max:255',
            'produit_id'     => 'required|exists:produit,id',
            'utilisateur_id' => 'nullable|exists:utilisateur,id',
        ]);

        // On récupère le produit pour mettre à jour son stock
        $produit = Produit::findOrFail($request->produit_id);

        // On vérifie qu'une sortie ne dépasse pas le stock disponible
        if ($request->type === 'SORTIE' && $produit->quantite < $request->quantite) {
            return response()->json([
                'message' => 'Stock insuffisant. Stock disponible : ' . $produit->quantite,
            ], 422);
            // 422 = Unprocessable Entity (données incorrectes)
        }

        // On crée le mouvement en base
        $mouvement = MouvementStock::create([
            'type'           => $request->type,
            'quantite'       => $request->quantite,
            'motif'          => $request->motif,
            'date_mouvement' => now(),
            'produit_id'     => $request->produit_id,
            'utilisateur_id' => $request->utilisateur_id,
        ]);

        // On met à jour la quantité du produit selon le type de mouvement
        if ($request->type === 'ENTREE') {
            // Entrée = on ajoute au stock
            $produit->increment('quantite', $request->quantite);
        } elseif ($request->type === 'SORTIE') {
            // Sortie = on retire du stock
            $produit->decrement('quantite', $request->quantite);
        } elseif ($request->type === 'INVENTAIRE') {
            // Inventaire = on force la quantité à la valeur donnée
            $produit->update(['quantite' => $request->quantite]);
        }

        // On vérifie si le stock est maintenant en dessous du seuil
        $alerte = $produit->fresh()->estEnRupture();
        // fresh() recharge le produit depuis la base avec la nouvelle quantité

        $mouvement->load(['produit', 'utilisateur']);

        return response()->json([
            'mouvement'    => $mouvement,
            'alerte_stock' => $alerte,
            // Si alerte = true, l'interface affichera un avertissement
            'message'      => $alerte
                ? '⚠️ Attention : stock en dessous du seuil d\'alerte !'
                : 'Mouvement enregistré avec succès.',
        ], 201);
    }

    // GET /api/mouvements/1 → détail d'un mouvement
    public function show(string $id): JsonResponse
    {
        $mouvement = MouvementStock::with(['produit', 'utilisateur'])->findOrFail($id);
        return response()->json($mouvement, 200);
    }

    // PUT /api/mouvements/1 → modification (rare mais possible)
    public function update(Request $request, string $id): JsonResponse
    {
        $mouvement = MouvementStock::findOrFail($id);

        $request->validate([
            'motif' => 'nullable|string|max:255',
        ]);

        $mouvement->update($request->only(['motif']));
        return response()->json($mouvement, 200);
    }

    // DELETE /api/mouvements/1 → supprime un mouvement
    public function destroy(string $id): JsonResponse
    {
        $mouvement = MouvementStock::findOrFail($id);
        $mouvement->delete();
        return response()->json(['message' => 'Mouvement supprimé avec succès.'], 200);
    }
}