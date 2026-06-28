<?php

// ── Correction problème mémoire ────────────────────────────────────
// Augmente la limite PHP à 1Go pour éviter les erreurs "memory exhausted"
ini_set('memory_limit', '1024M');

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Vérifie le mode maintenance
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Charge l'autoloader Composer
require __DIR__.'/../vendor/autoload.php';

// Démarre Laravel
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
