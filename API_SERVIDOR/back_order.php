<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/auth.php';

auth();

try {
    $pdo = db();
    $doc = trim($_GET['doc'] ?? '');

    if ($doc !== '') {
        $stmt = $pdo->prepare("
            SELECT
                DB_NAME() AS BASE_DATOS,
                COMPRA.CVE_DOC,
                COMPRA.STATUS,
                PAR_COMPRA.NUM_PAR,
                PAR_COMPRA.CVE_ART,
                PAR_COMPRA.CANT,
                PAR_COMPRA.PXR
            FROM dbo.COMPO02 AS COMPRA
            INNER JOIN dbo.PAR_COMPO02 AS PAR_COMPRA
                ON COMPRA.CVE_DOC = PAR_COMPRA.CVE_DOC
            WHERE COMPRA.CVE_DOC = ?
            ORDER BY PAR_COMPRA.NUM_PAR
        ");
        $stmt->execute([$doc]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'ok' => true,
            'total' => count($rows),
            'data' => $rows
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    $sql = "
        SELECT
            COMPRA.FECHA_DOC,
            COMPRA.CVE_DOC,
            COMPRA.SU_REFER,
            COMPRA.STATUS,
            COMPRA.CVE_OBS,
            PAR_COMPRA.NUM_PAR,
            PAR_COMPRA.CVE_ART,
            PAR_COMPRA.PXR,
            PAR_COMPRA.PXR AS PENDIENTES,
            PAR_COMPRA.CANT,
            INVE.DESCR,
            INVE.EXIST,
            INVE.UNI_MED,
            ISNULL(OBS.STR_OBS, 'SIN OBSERVACIONES') AS OBSERVACIONES
        FROM dbo.COMPO02 AS COMPRA
        INNER JOIN dbo.PAR_COMPO02 AS PAR_COMPRA 
            ON COMPRA.CVE_DOC = PAR_COMPRA.CVE_DOC
        INNER JOIN dbo.INVE02 AS INVE 
            ON PAR_COMPRA.CVE_ART = INVE.CVE_ART
        LEFT JOIN dbo.OBS_DOCC02 AS OBS 
            ON COMPRA.CVE_OBS = OBS.CVE_OBS
        WHERE 
            ROUND(ISNULL(PAR_COMPRA.PXR, 0), 6) > 0
            AND COMPRA.STATUS = 'E'
        ORDER BY COMPRA.FECHA_DOC DESC, COMPRA.CVE_DOC, PAR_COMPRA.NUM_PAR
    ";

    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'ok' => true,
        'total' => count($rows),
        'data' => $rows
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
