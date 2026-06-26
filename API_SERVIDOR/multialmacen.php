<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/auth.php';
auth();

try {
    $pdo = db();

    $cveAlm = $_GET['cve_alm'] ?? '200';

    $sql = "
        SELECT
            M.CVE_ART,
            I.DESCR,
            M.CVE_ALM,
            M.STATUS,
            M.EXIST,
            M.STOCK_MIN,
            M.STOCK_MAX
        FROM dbo.MULT02 M
        LEFT JOIN dbo.INVE02 I ON M.CVE_ART = I.CVE_ART
        WHERE 1 = 1
    ";

    $params = [];

    if ($cveAlm !== '' && $cveAlm != '200') {
        $sql .= " AND M.CVE_ALM = ? ";
        $params[] = $cveAlm;
    }

    $sql .= " ORDER BY M.CVE_ALM, M.CVE_ART ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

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