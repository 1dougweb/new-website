<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Evolution API Configuration
    |--------------------------------------------------------------------------
    |
    | Configure suas credenciais da Evolution API aqui.
    | Você pode obter essas informações no painel da Evolution API.
    |
    */

    'base_url' => env('EVOLUTION_API_BASE_URL', 'https://api.evolution-api.com'),
    'api_key' => env('EVOLUTION_API_KEY', ''),
    'instance_name' => env('EVOLUTION_API_INSTANCE_NAME', 'default'),
    'destination_phone' => env('EVOLUTION_API_DESTINATION_PHONE', ''),
];

