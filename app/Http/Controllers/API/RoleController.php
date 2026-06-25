<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RoleController extends Controller
{
    // GET /api/roles → liste tous les rôles
    public function index(): JsonResponse
    {
        $roles = Role::all();
        return response()->json($roles, 200);
    }

    // POST /api/roles → crée un rôle
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nom'         => 'required|string|max:50|unique:role,nom',
            'description' => 'nullable|string|max:255',
        ]);

        $role = Role::create($request->only(['nom', 'description']));
        return response()->json($role, 201);
    }

    // GET /api/roles/1 → détail d'un rôle avec ses utilisateurs
    public function show(string $id): JsonResponse
    {
        $role = Role::with('utilisateurs')->findOrFail($id);
        return response()->json($role, 200);
    }

    // PUT /api/roles/1 → modifie un rôle
    public function update(Request $request, string $id): JsonResponse
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'nom'         => 'required|string|max:50|unique:role,nom,' . $id,
            'description' => 'nullable|string|max:255',
        ]);

        $role->update($request->only(['nom', 'description']));
        return response()->json($role, 200);
    }

    // DELETE /api/roles/1 → supprime un rôle
    public function destroy(string $id): JsonResponse
    {
        $role = Role::findOrFail($id);
        $role->delete();
        return response()->json(['message' => 'Rôle supprimé avec succès.'], 200);
    }
}