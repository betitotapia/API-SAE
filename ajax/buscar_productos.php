<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . "/../includes/auth.php";
require_login();
require_once __DIR__ . "/../includes/api.php";

$q = trim($_GET['q'] ?? '');

if (strlen($q) < 2) {
    echo json_encode(['productos' => []]);
    exit;
}

try {
    $api = new SAEApi();
    $response = $api->productos($q, 100);
    $productos = $response['data'] ?? [];
    $toLower = function ($value) {
        return function_exists('mb_strtolower')
            ? mb_strtolower($value, 'UTF-8')
            : strtolower($value);
    };
    $qLower = $toLower($q);
    $resultados = [];

    foreach ($productos as $producto) {
        $cveArt = (string)($producto['CVE_ART'] ?? '');
        $descr = (string)($producto['DESCR'] ?? '');
        $cveAlter = (string)($producto['CVE_ALTER'] ?? '');

        $texto = $toLower($cveArt . ' ' . $descr . ' ' . $cveAlter);

        if (strpos($texto, $qLower) === false) {
            continue;
        }

        $resultados[] = [
            'CVE_ART' => $producto['CVE_ART'] ?? '',
            'DESCR' => $producto['DESCR'] ?? '',
            'EXIST' => $producto['EXIST'] ?? '',
            'TOTAL_PXR' => $producto['TOTAL_PXR'] ?? '0',
            'ORDENES_COMPRA' => $producto['ORDENES_COMPRA'] ?? '',
            'PROVEEDORES' => $producto['PROVEEDORES'] ?? '',
        ];

    }

    echo json_encode(['productos' => $resultados], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    $response = ['error' => 'Error al consultar productos en API SAE.'];

    if (isset($_GET['debug']) && $_GET['debug'] === '1') {
        $response['debug'] = $e->getMessage();
    }

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
}
