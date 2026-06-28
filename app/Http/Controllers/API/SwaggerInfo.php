<?php

namespace App\Http\Controllers\API;

/**
 * @OA\Info(
 *     title="GestionCodes API",
 *     version="1.0.0",
 *     description="API REST de gestion et génération de codes-barres pour PME."
 * )
 *
 * @OA\Server(
 *     url="http://127.0.0.1:8000",
 *     description="Serveur local"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
class SwaggerInfo {}