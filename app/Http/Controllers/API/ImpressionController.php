<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Impression;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImpressionController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $impressions = Impression::with([
            'codeBarre:id,format,valeur,produit_id',
            'utilisateur:id,nom,login',
        ])->latest()->get();
        return $this->success($impressions, 'Liste des impressions.');
    }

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

        $impression->load([
            'codeBarre:id,format,valeur',
            'utilisateur:id,nom,login',
        ]);

        return $this->created($impression, 'Impression enregistrée avec succès.');
    }

    public function show(string $id): JsonResponse
    {
        $i = Impression::with([
            'codeBarre:id,format,valeur,produit_id',
            'utilisateur:id,nom,login',
        ])->findOrFail($id);
        return $this->success($i);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $i = Impression::findOrFail($id);
        $request->validate([
            'nombre'  => 'required|integer|min:1',
            'taille'  => 'nullable|string|max:50',
            'couleur' => 'nullable|string|max:50',
        ]);
        $i->update($request->only(['nombre','taille','couleur']));
        return $this->success($i, 'Impression modifiée.');
    }

    public function destroy(string $id): JsonResponse
    {
        Impression::findOrFail($id)->delete();
        return $this->success(null, 'Impression supprimée.');
    }
}
