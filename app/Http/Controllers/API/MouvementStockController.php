<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\Utilisateur;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MouvementStockController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $mouvements = MouvementStock::select(
            'id','type','quantite','motif',
            'date_mouvement','produit_id','utilisateur_id','created_at'
        )->latest()->get();

        $data = $mouvements->map(function ($m) {
            $produit = Produit::select('id','nom','reference','quantite')->find($m->produit_id);
            $user    = $m->utilisateur_id
                ? Utilisateur::select('id','nom','login')->find($m->utilisateur_id)
                : null;
            return [
                'id'             => $m->id,
                'type'           => $m->type,
                'quantite'       => $m->quantite,
                'motif'          => $m->motif,
                'date_mouvement' => $m->date_mouvement,
                'produit'        => $produit,
                'utilisateur'    => $user,
                'created_at'     => $m->created_at,
            ];
        });

        return $this->success($data, 'Liste des mouvements.');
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

        if ($request->type === 'SORTIE' && $produit->quantite < $request->quantite) {
            return $this->error('Stock insuffisant. Disponible : '.$produit->quantite, 422);
        }

        $m = MouvementStock::create([
            'type'           => $request->type,
            'quantite'       => $request->quantite,
            'motif'          => $request->motif,
            'date_mouvement' => now(),
            'produit_id'     => $request->produit_id,
            'utilisateur_id' => $request->utilisateur_id,
        ]);

        match($request->type) {
            'ENTREE'     => $produit->increment('quantite', $request->quantite),
            'SORTIE'     => $produit->decrement('quantite', $request->quantite),
            'INVENTAIRE' => $produit->update(['quantite' => $request->quantite]),
        };

        $produit->refresh();

        return $this->created([
            'mouvement'    => $m,
            'stock_actuel' => $produit->quantite,
            'alerte_stock' => $produit->estEnRupture(),
        ], 'Mouvement enregistré.');
    }

    public function show(string $id): JsonResponse
    {
        $m       = MouvementStock::findOrFail($id);
        $produit = Produit::select('id','nom','reference','quantite')->find($m->produit_id);
        $user    = $m->utilisateur_id
            ? Utilisateur::select('id','nom','login')->find($m->utilisateur_id)
            : null;

        return $this->success([
            'id'          => $m->id,
            'type'        => $m->type,
            'quantite'    => $m->quantite,
            'motif'       => $m->motif,
            'produit'     => $produit,
            'utilisateur' => $user,
        ]);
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