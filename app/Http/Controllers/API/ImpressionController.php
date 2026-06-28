<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Impression;
use App\Models\CodeBarre;
use App\Models\Produit;
use App\Models\Utilisateur;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImpressionController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $impressions = Impression::select(
            'id','nombre','taille','couleur',
            'date_impression','code_barre_id','utilisateur_id','created_at'
        )->latest()->get();

        $data = $impressions->map(function ($i) {
            $code = CodeBarre::select('id','format','valeur','produit_id')->find($i->code_barre_id);
            $produit = $code ? Produit::select('id','nom','reference')->find($code->produit_id) : null;
            $user = $i->utilisateur_id
                ? Utilisateur::select('id','nom','login')->find($i->utilisateur_id)
                : null;
            return [
                'id'              => $i->id,
                'nombre'          => $i->nombre,
                'taille'          => $i->taille,
                'couleur'         => $i->couleur,
                'date_impression' => $i->date_impression,
                'code_barre'      => $code,
                'produit'         => $produit,
                'utilisateur'     => $user,
                'created_at'      => $i->created_at,
            ];
        });

        return $this->success($data, 'Liste des impressions.');
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nombre'         => 'required|integer|min:1',
            'taille'         => 'nullable|string|max:50',
            'couleur'        => 'nullable|string|max:50',
            'code_barre_id'  => 'required|exists:code_barre,id',
            'utilisateur_id' => 'nullable|exists:utilisateur,id',
        ]);

        $i = Impression::create([
            'nombre'          => $request->nombre,
            'taille'          => $request->taille,
            'couleur'         => $request->couleur,
            'date_impression' => now(),
            'code_barre_id'   => $request->code_barre_id,
            'utilisateur_id'  => $request->utilisateur_id,
        ]);

        return $this->created($i, 'Impression enregistrée.');
    }

    public function show(string $id): JsonResponse
    {
        $i    = Impression::findOrFail($id);
        $code = CodeBarre::select('id','format','valeur')->find($i->code_barre_id);
        return $this->success(['impression'=>$i,'code_barre'=>$code]);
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