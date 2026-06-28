<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Fournisseur;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        return $this->success(Fournisseur::all(), 'Liste des fournisseurs.');
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nom'       => 'required|string|max:150',
            'contact'   => 'nullable|string|max:100',
            'telephone' => 'nullable|string|max:30',
            'email'     => 'nullable|email|max:150',
            'adresse'   => 'nullable|string|max:255',
        ]);
        $f = Fournisseur::create($request->only(['nom','contact','telephone','email','adresse']));
        return $this->created($f, 'Fournisseur créé avec succès.');
    }

    public function show(string $id): JsonResponse
    {
        $f = Fournisseur::with('produits:id,nom,reference,prix,quantite,fournisseur_id')
                        ->findOrFail($id);
        return $this->success($f);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $f = Fournisseur::findOrFail($id);
        $request->validate([
            'nom'       => 'required|string|max:150',
            'contact'   => 'nullable|string|max:100',
            'telephone' => 'nullable|string|max:30',
            'email'     => 'nullable|email|max:150',
            'adresse'   => 'nullable|string|max:255',
        ]);
        $f->update($request->only(['nom','contact','telephone','email','adresse']));
        return $this->success($f, 'Fournisseur modifié avec succès.');
    }

    public function destroy(string $id): JsonResponse
    {
        Fournisseur::findOrFail($id)->delete();
        return $this->success(null, 'Fournisseur supprimé avec succès.');
    }
}
