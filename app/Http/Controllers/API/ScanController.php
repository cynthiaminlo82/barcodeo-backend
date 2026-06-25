<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Scan;
use App\Models\CodeBarre;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ScanController extends Controller
{
    // GET /api/scans → liste tous les scans
    public function index(): JsonResponse
    {
        $scans = Scan::with(['produit', 'utilisateur'])->get();
        return response()->json($scans, 200);
    }

    // POST /api/scans → enregistre un scan et retourne les infos du produit
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'valeur'         => 'required|string',
            // valeur = ce que le scanner a lu
            'source'         => 'required|in:USB,WEBCAM,SMARTPHONE',
            'utilisateur_id' => 'nullable|exists:utilisateur,id',
        ]);

        // On cherche le code-barres correspondant à la valeur scannée
        $codeBarre = CodeBarre::where('valeur', $request->valeur)->first();

        // Si le code-barres n'existe pas en base → produit inconnu
        if (!$codeBarre) {
            return response()->json([
                'message' => 'Code-barres non reconnu : ' . $request->valeur,
            ], 404);
        }

        // On récupère le produit lié à ce code-barres
        $produit = Produit::with(['categorie', 'fournisseur'])
                          ->findOrFail($codeBarre->produit_id);

        // On enregistre le scan en base
        $scan = Scan::create([
            'source'         => $request->source,
            'date_scan'      => now(),
            'produit_id'     => $produit->id,
            'utilisateur_id' => $request->utilisateur_id,
        ]);

        // On retourne les infos complètes du produit (RF18 de votre rapport)
        return response()->json([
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
        ], 201);
    }

    // GET /api/scans/1 → détail d'un scan
    public function show(string $id): JsonResponse
    {
        $scan = Scan::with(['produit', 'utilisateur'])->findOrFail($id);
        return response()->json($scan, 200);
    }

    // PUT /api/scans/1 → modification
    public function update(Request $request, string $id): JsonResponse
    {
        $scan = Scan::findOrFail($id);
        $request->validate(['source' => 'required|in:USB,WEBCAM,SMARTPHONE']);
        $scan->update($request->only(['source']));
        return response()->json($scan, 200);
    }

    // DELETE /api/scans/1 → supprime un scan
    public function destroy(string $id): JsonResponse
    {
        $scan = Scan::findOrFail($id);
        $scan->delete();
        return response()->json(['message' => 'Scan supprimé avec succès.'], 200);
    }
}