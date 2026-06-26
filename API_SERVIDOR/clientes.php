<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/auth.php';
auth();

try {
    $pdo = db();

    $sql = "
        SELECT
            CLAVE,
            STATUS,
            NOMBRE,
            NOMBRECOMERCIAL,
            RFC,
            CALLE,
            NUMINT,
            NUMEXT,
            COLONIA,
            CODIGO,
            LOCALIDAD,
            MUNICIPIO,
            ESTADO,
            TELEFONO,
            EMAILPRED,
            USO_CFDI,
            METODODEPAGO,
            FORMADEPAGOSAT,
            REG_FISC
        FROM dbo.CLIE02
        ORDER BY NOMBRE ASC
    ";

    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'ok' => true,
        'total' => count($rows),
        'data' => $rows
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
