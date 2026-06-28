<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Scan;
use App\Models\CodeBarre;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Models\Utilisateur;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $scans = Scan::select(
            'id','source','date_scan','produit_id','utilisateur_id','created_at'
        )->latest()->get();

        $data = $scans->map(function ($s) {
            $produit = Produit::select('id','nom','reference','prix','quantite')->find($s->produit_id);
            $user    = $s->utilisateur_id
                ? Utilisateur::select('id','nom','login')->find($s->utilisateur_id)
                : null;
            return [
                'id'          => $s->id,
                'source'      => $s->source,
                'date_scan'   => $s->date_scan,
                'produit'     => $produit,
                'utilisateur' => $user,
                'created_at'  => $s->created_at,
            ];
        });

        return $this->success($data, 'Liste des scans.');
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'valeur'         => 'required|string',
            'source'         => 'required|in:USB,WEBCAM,SMARTPHONE',
            'utilisateur_id' => 'nullable|exists:utilisateur,id',
        ]);

        $code = CodeBarre::where('valeur', $request->valeur)->first();

        if (!$code) {
            return $this->error('Code-barres non reconnu : '.$request->valeur, 404);
        }

        $produit    = Produit::findOrFail($code->produit_id);
        $categorie  = $produit->categorie_id
            ? Categorie::select('id','nom')->find($produit->categorie_id)
            : null;
        $fournisseur = $produit->fournisseur_id
            ? Fournisseur::select('id','nom')->find($produit->fournisseur_id)
            : null;

        $scan = Scan::create([
            'source'         => $request->source,
            'date_scan'      => now(),
            'produit_id'     => $produit->id,
            'utilisateur_id' => $request->utilisateur_id,
        ]);

        return $this->created([
            'scan'   => $scan,
            'produit' => [
                'id'          => $produit->id,
                'nom'         => $produit->nom,
                'reference'   => $produit->reference,
                'prix'        => $produit->prix,
                'quantite'    => $produit->quantite,
                'categorie'   => $categorie?->nom,
                'fournisseur' => $fournisseur?->nom,
                'en_rupture'  => $produit->estEnRupture(),
            ],
        ], 'Produit trouvé.');
    }

    public function show(string $id): JsonResponse
    {
        $s       = Scan::findOrFail($id);
        $produit = Produit::select('id','nom','reference','prix','quantite')->find($s->produit_id);
        return $this->success(['scan'=>$s,'produit'=>$produit]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $s = Scan::findOrFail($id);
        $request->validate(['source' => 'required|in:USB,WEBCAM,SMARTPHONE']);
        $s->update($request->only(['source']));
        return $this->success($s, 'Scan modifié.');
    }

    public function destroy(string $id): JsonResponse
    {
        Scan::findOrFail($id)->delete();
        return $this->success(null, 'Scan supprimé.');
    }
}