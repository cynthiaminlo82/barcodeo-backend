<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Impression;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ImpressionController extends Controller
{
    // GET /api/impressions → liste toutes les impressions
    public function index(): JsonResponse
    {
        $impressions = Impression::with(['codeBarre', 'utilisateur'])->get();
        return response()->json($impressions, 200);
    }

    // POST /api/impressions → enregistre une impression
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nombre'          => 'required|integer|min:1',
            'taille'          => 'nullable|string|max:50',
            'couleur'         => 'nullable|string|max:50',
            'code_barre_id'   => 'required|exists:code_barre,id',
            'utilisateur_id'  => 'nullable|exists:utilisateur,id',
        ]);

        $impression = Impression::create([
            'nombre'          => $request->nombre,
            'taille'          => $request->taille,
            'couleur'         => $request->couleur,
            'date_impression' => now(),
            'code_barre_id'   => $request->code_barre_id,
            'utilisateur_id'  => $request->utilisateur_id,
        ]);

        $impression->load(['codeBarre', 'utilisateur']);
        return response()->json($impression, 201);
    }

    // GET /api/impressions/1 → détail d'une impression
    public function show(string $id): JsonResponse
    {
        $impression = Impression::with(['codeBarre', 'utilisateur'])->findOrFail($id);
        return response()->json($impression, 200);
    }

    // PUT /api/impressions/1 → modifie une impression
    public function update(Request $request, string $id): JsonResponse
    {
        $impression = Impression::findOrFail($id);

        $request->validate([
            'nombre'  => 'required|integer|min:1',
            'taille'  => 'nullable|string|max:50',
            'couleur' => 'nullable|string|max:50',
        ]);

        $impression->update($request->only(['nombre', 'taille', 'couleur']));
        return response()->json($impression, 200);
    }

    // DELETE /api/impressions/1 → supprime une impression
    public function destroy(string $id): JsonResponse
    {
        $impression = Impression::findOrFail($id);
        $impression->delete();
        return response()->json(['message' => 'Impression supprimée avec succès.'], 200);
    }
}