<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\CategorieController;
use App\Http\Controllers\API\FournisseurController;
use App\Http\Controllers\API\ProduitController;
use App\Http\Controllers\API\CodeBarreController;
use App\Http\Controllers\API\ImpressionController;
use App\Http\Controllers\API\MouvementStockController;
use App\Http\Controllers\API\ScanController;
use App\Http\Controllers\API\UtilisateurController;
use App\Http\Controllers\API\RoleController;

// ── Catégories ──────────────────────────────────────────────────
Route::apiResource('categories', CategorieController::class);

// ── Rôles ───────────────────────────────────────────────────────
Route::apiResource('roles', RoleController::class);

// ── Fournisseurs ─────────────────────────────────────────────────
Route::apiResource('fournisseurs', FournisseurController::class);

// ── Utilisateurs ─────────────────────────────────────────────────
Route::apiResource('utilisateurs', UtilisateurController::class);

// ── Produits ─────────────────────────────────────────────────────
Route::apiResource('produits', ProduitController::class);

// ── Codes-barres ─────────────────────────────────────────────────
// ⚠️ Route personnalisée AVANT apiResource
Route::get('codes-barres/produit/{produitId}', [CodeBarreController::class, 'parProduit']);
Route::apiResource('codes-barres', CodeBarreController::class);

// ── Impressions ───────────────────────────────────────────────────
Route::apiResource('impressions', ImpressionController::class);

// ── Mouvements de stock ───────────────────────────────────────────
Route::apiResource('mouvements', MouvementStockController::class);

// ── Scans ─────────────────────────────────────────────────────────
Route::apiResource('scans', ScanController::class);