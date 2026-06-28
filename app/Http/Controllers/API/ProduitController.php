<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        // On charge les produits SANS with() pour éviter toute boucle
        $produits = Produit::select(
            'id','reference','nom','description',
            'prix','quantite','seuil_alerte',
            'categorie_id','fournisseur_id','created_at'
        )->get();

        // On enrichit manuellement chaque produit
        $produits = $produits->map(function ($p) {
            $cat   = $p->categorie_id
                ? Categorie::select('id','nom')->find($p->categorie_id)
                : null;
            $fourn = $p->fournisseur_id
                ? Fournisseur::select('id','nom')->find($p->fournisseur_id)
                : null;

            return [
                'id'             => $p->id,
                'reference'      => $p->reference,
                'nom'            => $p->nom,
                'description'    => $p->description,
                'prix'           => $p->prix,
                'quantite'       => $p->quantite,
                'seuil_alerte'   => $p->seuil_alerte,
                'categorie_id'   => $p->categorie_id,
                'fournisseur_id' => $p->fournisseur_id,
                'categorie'      => $cat,
                'fournisseur'    => $fourn,
                'en_rupture'     => $p->estEnRupture(),
                'created_at'     => $p->created_at,
            ];
        });

        return $this->success($produits, 'Liste des produits.');
    }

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
            'reference','nom','description','prix',
            'quantite','seuil_alerte','categorie_id','fournisseur_id',
        ]));

        $cat   = $produit->categorie_id
            ? Categorie::select('id','nom')->find($produit->categorie_id)
            : null;
        $fourn = $produit->fournisseur_id
            ? Fournisseur::select('id','nom')->find($produit->fournisseur_id)
            : null;

        return $this->created([
            'id'          => $produit->id,
            'reference'   => $produit->reference,
            'nom'         => $produit->nom,
            'prix'        => $produit->prix,
            'quantite'    => $produit->quantite,
            'seuil_alerte'=> $produit->seuil_alerte,
            'categorie'   => $cat,
            'fournisseur' => $fourn,
            'en_rupture'  => $produit->estEnRupture(),
        ], 'Produit créé avec succès.');
    }

    public function show(string $id): JsonResponse
    {
        $p = Produit::findOrFail($id);

        $cat   = $p->categorie_id
            ? Categorie::select('id','nom')->find($p->categorie_id)
            : null;
        $fourn = $p->fournisseur_id
            ? Fournisseur::select('id','nom')->find($p->fournisseur_id)
            : null;

        // Codes-barres sans relation
        $codes = \App\Models\CodeBarre::select('id','format','valeur','chemin_image','created_at')
                                      ->where('produit_id', $id)
                                      ->get();

        return $this->success([
            'id'          => $p->id,
            'reference'   => $p->reference,
            'nom'         => $p->nom,
            'description' => $p->description,
            'prix'        => $p->prix,
            'quantite'    => $p->quantite,
            'seuil_alerte'=> $p->seuil_alerte,
            'categorie'   => $cat,
            'fournisseur' => $fourn,
            'codes_barre' => $codes,
            'en_rupture'  => $p->estEnRupture(),
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $produit = Produit::findOrFail($id);

        $request->validate([
            'reference'      => 'required|string|max:50|unique:produit,reference,'.$id,
            'nom'            => 'required|string|max:150',
            'description'    => 'nullable|string',
            'prix'           => 'required|numeric|min:0',
            'quantite'       => 'required|integer|min:0',
            'seuil_alerte'   => 'nullable|integer|min:0',
            'categorie_id'   => 'nullable|exists:categorie,id',
            'fournisseur_id' => 'nullable|exists:fournisseur,id',
        ]);

        $produit->update($request->only([
            'reference','nom','description','prix',
            'quantite','seuil_alerte','categorie_id','fournisseur_id',
        ]));

        $cat   = $produit->categorie_id
            ? Categorie::select('id','nom')->find($produit->categorie_id)
            : null;
        $fourn = $produit->fournisseur_id
            ? Fournisseur::select('id','nom')->find($produit->fournisseur_id)
            : null;

        return $this->success([
            'id'          => $produit->id,
            'reference'   => $produit->reference,
            'nom'         => $produit->nom,
            'prix'        => $produit->prix,
            'quantite'    => $produit->quantite,
            'seuil_alerte'=> $produit->seuil_alerte,
            'categorie'   => $cat,
            'fournisseur' => $fourn,
            'en_rupture'  => $produit->estEnRupture(),
        ], 'Produit modifié avec succès.');
    }

    public function destroy(string $id): JsonResponse
    {
        Produit::findOrFail($id)->delete();
        return $this->success(null, 'Produit supprimé avec succès.');
    }
}