<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    use ApiResponse;

    // GET /api/roles
    public function index(): JsonResponse
    {
        return $this->success(Role::all(), 'Liste des rôles.');
    }

    // POST /api/roles
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nom'         => 'required|string|max:50|unique:role,nom',
            'description' => 'nullable|string|max:255',
        ]);
        $role = Role::create($request->only(['nom', 'description']));
        return $this->created($role, 'Rôle créé avec succès.');
    }

    // GET /api/roles/{id}
    public function show(string $id): JsonResponse
    {
        $role = Role::findOrFail($id);
        return $this->success($role);
    }

    // PUT /api/roles/{id}
    public function update(Request $request, string $id): JsonResponse
    {
        $role = Role::findOrFail($id);
        $request->validate([
            'nom'         => 'required|string|max:50|unique:role,nom,' . $id,
            'description' => 'nullable|string|max:255',
        ]);
        $role->update($request->only(['nom', 'description']));
        return $this->success($role, 'Rôle modifié avec succès.');
    }

    // DELETE /api/roles/{id}
    public function destroy(string $id): JsonResponse
    {
        $role = Role::findOrFail($id);
        $role->delete();
        return $this->success(null, 'Rôle supprimé avec succès.');
    }
}
