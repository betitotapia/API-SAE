<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/auth.php';
auth();

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        throw new InvalidArgumentException('JSON invalido.');
    }

    $skus = $input['skus'] ?? [];
    $almacenes = $input['almacenes'] ?? [];

    if (!is_array($skus) || !is_array($almacenes) || empty($skus) || empty($almacenes)) {
        throw new InvalidArgumentException('Debes enviar skus y almacenes.');
    }

    $skus = array_values(array_unique(array_filter(array_map(function ($sku) {
        return preg_replace('/\s+/', '', (string)$sku);
    }, $skus))));

    $almacenes = array_values(array_unique(array_filter(array_map(function ($almacen) {
        return preg_replace('/\s+/', '', (string)$almacen);
    }, $almacenes))));

    if (empty($skus) || empty($almacenes)) {
        throw new InvalidArgumentException('No hay SKUs o almacenes validos.');
    }

    $pdo = db();

    $stmtSku = $pdo->prepare("SELECT CVE_ART FROM dbo.INVE02 WHERE CVE_ART = ?");
    $stmtAlmacen = $pdo->prepare("SELECT CVE_ALM FROM dbo.ALMACENES02 WHERE CVE_ALM = ?");
    $stmtMulti = $pdo->prepare("SELECT 1 FROM dbo.MULT02 WHERE CVE_ART = ? AND CVE_ALM = ?");
    $stmtInsert = $pdo->prepare("
        INSERT INTO dbo.MULT02 (CVE_ART, CVE_ALM, STATUS, CTRL_ALM, EXIST)
        VALUES (?, ?, 'A', '', 0)
    ");

    $result = [];

    foreach ($almacenes as $almacen) {
        $stmtAlmacen->execute([$almacen]);
        $almacenExiste = (bool)$stmtAlmacen->fetchColumn();

        foreach ($skus as $sku) {
            if (!$almacenExiste) {
                $result[] = ['sku' => $sku, 'estado' => 'ALMACEN NO EXISTE', 'almacen' => $almacen];
                continue;
            }

            $stmtSku->execute([$sku]);
            $skuExiste = (bool)$stmtSku->fetchColumn();

            if (!$skuExiste) {
                $result[] = ['sku' => $sku, 'estado' => 'SKU NO EXISTE EN INVE02', 'almacen' => $almacen];
                continue;
            }

            $stmtMulti->execute([$sku, $almacen]);
            $multiExiste = (bool)$stmtMulti->fetchColumn();

            if ($multiExiste) {
                $result[] = ['sku' => $sku, 'estado' => 'YA EXISTE', 'almacen' => $almacen];
                continue;
            }

            $stmtInsert->execute([$sku, $almacen]);
            $result[] = ['sku' => $sku, 'estado' => 'INSERTADO CORRECTAMENTE', 'almacen' => $almacen];
        }
    }

    echo json_encode([
        'ok' => true,
        'total' => count($result),
        'data' => $result,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
