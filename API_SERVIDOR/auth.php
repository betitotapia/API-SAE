<?php

require_once __DIR__ . '/config.php';

function auth()
{
    $env = env_api();
    $tokenPermitido = $env['API_TOKEN'] ?? '';

    $headers = getallheaders();
    $auth = $headers['Authorization'] ?? '';

    if ($auth !== 'Bearer ' . $tokenPermitido) {
        http_response_code(401);
        echo json_encode([
            'ok' => false,
            'error' => 'No autorizado'
        ]);
        exit;
    }
}