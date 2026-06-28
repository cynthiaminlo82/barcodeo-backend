<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MouvementStockController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $mouvements = MouvementStock::with([
            'produit:id,nom,reference,quantite',
            'utilisateur:id,nom,login',
        ])->latest()->get();

        return $this->success($mouvements, 'Liste des mouvements de stock.');
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'type'           => 'required|in:ENTREE,SORTIE,INVENTAIRE',
            'quantite'       => 'required|integer|min:1',
            'motif'          => 'nullable|string|max:255',
            'produit_id'     => 'required|exists:produit,id',
            'utilisateur_id' => 'nullable|exists:utilisateur,id',
        ]);

        $produit = Produit::findOrFail($request->produit_id);

        // Vérification : stock suffisant pour une sortie
        if ($request->type === 'SORTIE' && $produit->quantite < $request->quantite) {
            return $this->error(
                'Stock insuffisant. Stock disponible : ' . $produit->quantite . ' unité(s).',
                422
            );
        }

        // Enregistre le mouvement
        $mouvement = MouvementStock::create([
            'type'           => $request->type,
            'quantite'       => $request->quantite,
            'motif'          => $request->motif,
            'date_mouvement' => now(),
            'produit_id'     => $request->produit_id,
            'utilisateur_id' => $request->utilisateur_id,
        ]);

        // Met à jour le stock du produit selon le type
        match($request->type) {
            'ENTREE'     => $produit->increment('quantite', $request->quantite),
            'SORTIE'     => $produit->decrement('quantite', $request->quantite),
            'INVENTAIRE' => $produit->update(['quantite' => $request->quantite]),
        };

        // Recharge le produit pour vérifier le stock après mouvement
        $produit->refresh();
        $alerteStock = $produit->estEnRupture();

        $mouvement->load([
            'produit:id,nom,reference,quantite',
            'utilisateur:id,nom,login',
        ]);

        return $this->created([
            'mouvement'    => $mouvement,
            'alerte_stock' => $alerteStock,
            'message'      => $alerteStock
                ? '⚠️ Attention : stock sous le seuil d\'alerte !'
                : 'Mouvement enregistré avec succès.',
            'stock_actuel' => $produit->quantite,
        ], 'Mouvement enregistré.');
    }

    public function show(string $id): JsonResponse
    {
        $m = MouvementStock::with([
            'produit:id,nom,reference,quantite',
            'utilisateur:id,nom,login',
        ])->findOrFail($id);
        return $this->success($m);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $m = MouvementStock::findOrFail($id);
        $request->validate(['motif' => 'nullable|string|max:255']);
        $m->update($request->only(['motif']));
        return $this->success($m, 'Mouvement modifié.');
    }

    public function destroy(string $id): JsonResponse
    {
        MouvementStock::findOrFail($id)->delete();
        return $this->success(null, 'Mouvement supprimé.');
    }
}
