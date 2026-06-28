<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'docs/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];

//return [
    // //Autorise les requêtes cross-origin depuis le frontend React (localhost:3000)
    //'paths' => ['api/*', 'sanctum/csrf-cookie', 'docs/*'],

    //'allowed_methods' => ['*'],

    //'allowed_origins' => [
        //'http://localhost:3000',
        //'http://127.0.0.1:3000',
        //'http://localhost:5173',
        //'http://127.0.0.1:5173',
    //],

    //'allowed_origins_patterns' => [],

    //'allowed_headers' => ['*'],

    //'exposed_headers' => [],

    //'max_age' => 0,

    // //Nécessaire pour Sanctum (envoie les cookies d'authentification)
    //'supports_credentials' => true,
//];



