<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/auth.php';
auth();

$cveArt = $_GET['id'] ?? '';

if ($cveArt === '') {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'error' => 'Falta parámetro id'
    ]);
    exit;
}

try {
    $pdo = db();

    $sql = "
        SELECT 
            CVE_ART,
            LOTE,
            CVE_ALM,
            FCHCADUC AS caducidad,
            CANTIDAD
        FROM dbo.LTPD02
        WHERE CVE_ART = ?
        ORDER BY CVE_ALM ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cveArt]);

    echo json_encode([
        'ok' => true,
        'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}