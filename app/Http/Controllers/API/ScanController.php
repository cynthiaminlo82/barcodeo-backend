<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Scan;
use App\Models\CodeBarre;
use App\Models\Produit;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $scans = Scan::with([
            'produit:id,nom,reference,prix,quantite',
            'utilisateur:id,nom,login',
        ])->latest()->get();
        return $this->success($scans, 'Liste des scans.');
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'valeur'         => 'required|string',
            'source'         => 'required|in:USB,WEBCAM,SMARTPHONE',
            'utilisateur_id' => 'nullable|exists:utilisateur,id',
        ]);

        // Cherche le code-barres par sa valeur
        $codeBarre = CodeBarre::where('valeur', $request->valeur)->first();

        if (!$codeBarre) {
            return $this->error('Code-barres non reconnu : ' . $request->valeur, 404);
        }

        $produit = Produit::with([
            'categorie:id,nom',
            'fournisseur:id,nom',
        ])->findOrFail($codeBarre->produit_id);

        // Enregistre le scan
        $scan = Scan::create([
            'source'         => $request->source,
            'date_scan'      => now(),
            'produit_id'     => $produit->id,
            'utilisateur_id' => $request->utilisateur_id,
        ]);

        return $this->created([
            'scan'    => $scan,
            'produit' => [
                'id'          => $produit->id,
                'nom'         => $produit->nom,
                'reference'   => $produit->reference,
                'prix'        => $produit->prix,
                'quantite'    => $produit->quantite,
                'categorie'   => $produit->categorie?->nom,
                'fournisseur' => $produit->fournisseur?->nom,
                'en_rupture'  => $produit->estEnRupture(),
            ],
        ], 'Produit trouvé.');
    }

    public function show(string $id): JsonResponse
    {
        $s = Scan::with([
            'produit:id,nom,reference,prix,quantite',
            'utilisateur:id,nom,login',
        ])->findOrFail($id);
        return $this->success($s);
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
