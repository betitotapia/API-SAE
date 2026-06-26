<?php
set_time_limit(1500);

require_once "includes/auth.php";
require_admin();
require_once "includes/api.php";

header('Content-Type: application/json; charset=utf-8');

try {
    if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Error al subir el archivo CSV.');
    }

    $almacenes = $_POST['almacenes'] ?? [];

    if (!is_array($almacenes) || empty($almacenes)) {
        throw new RuntimeException('Selecciona al menos un almacen.');
    }

    $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');

    if ($handle === false) {
        throw new RuntimeException('No se pudo leer el archivo CSV.');
    }

    $skus = [];
    $row = 0;

    while (($data = fgetcsv($handle, 1000, ",")) !== false) {
        $row++;
        $sku = preg_replace('/\s+/', '', $data[0] ?? '');

        if ($row === 1 && strtoupper($sku) === 'SKU') {
            continue;
        }

        if ($sku !== '') {
            $skus[] = $sku;
        }
    }

    fclose($handle);

    if (empty($skus)) {
        throw new RuntimeException('El archivo no contiene SKUs validos.');
    }

    $api = new SAEApi();
    $response = $api->altaMultialmacen($skus, $almacenes);

    echo json_encode($response['data'] ?? [], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    echo json_encode([
        [
            'sku' => '',
            'estado' => $e->getMessage(),
            'almacen' => '',
        ]
    ], JSON_UNESCAPED_UNICODE);
}
