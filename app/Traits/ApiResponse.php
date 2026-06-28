<?php

namespace App\Traits;

/**
 * Trait ApiResponse
 * Uniformise toutes les réponses JSON de l'API.
 * Chaque réponse a la même structure : success, message, data, code.
 */
trait ApiResponse
{
    // ── Réponse succès (200) ────────────────────────────────────────
    protected function success(mixed $data, string $message = 'Opération réussie.', int $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
            'code'    => $code,
        ], $code);
    }

    // ── Réponse création (201) ──────────────────────────────────────
    protected function created(mixed $data, string $message = 'Créé avec succès.')
    {
        return $this->success($data, $message, 201);
    }

    // ── Réponse erreur ──────────────────────────────────────────────
    protected function error(string $message, int $code = 400, mixed $errors = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
            'code'    => $code,
        ], $code);
    }

    // ── Non trouvé (404) ────────────────────────────────────────────
    protected function notFound(string $message = 'Ressource introuvable.')
    {
        return $this->error($message, 404);
    }

    // ── Non autorisé (403) ──────────────────────────────────────────
    protected function unauthorized(string $message = 'Action non autorisée.')
    {
        return $this->error($message, 403);
    }
}
