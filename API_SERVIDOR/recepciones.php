<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/auth.php';
auth();

$fechaInicio = trim($_GET['f_inicio'] ?? '');
$fechaFinal = trim($_GET['f_final'] ?? '');

if ($fechaInicio === '' || $fechaFinal === '') {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'error' => 'Faltan parametros f_inicio y f_final'
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

try {
    $inicio = new DateTime($fechaInicio);
    $final = new DateTime($fechaFinal);
    $final->setTime(23, 59, 59);

    $pdo = db();

    $sql = "
        SELECT
            REC.FECHA_DOC,
            REC.CVE_DOC,
            REC.SU_REFER,
            REC.STATUS,
            REC.CVE_OBS,
            REC.NUM_ALMA,
            REC.CVE_CLPV,
            REC.SERIE,
            REC.FOLIO,
            PAR_REC.NUM_PAR,
            PAR_REC.CVE_ART,
            PAR_REC.PXR,
            PAR_REC.CANT,
            ISNULL(ALT.CVE_ALTER, '') AS CVE_ALTER,
            INVE.DESCR,
            INVE.EXIST,
            INVE.UNI_MED,
            ISNULL(PROV.PROVEEDOR, '') AS PROVEEDOR,
            ISNULL(OBS.STR_OBS, 'SIN OBSERVACIONES') AS OBSERVACIONES
        FROM dbo.COMPR02 AS REC
        INNER JOIN dbo.PAR_COMPR02 AS PAR_REC
            ON PAR_REC.CVE_DOC = REC.CVE_DOC
        INNER JOIN dbo.INVE02 AS INVE
            ON PAR_REC.CVE_ART = INVE.CVE_ART
        LEFT JOIN dbo.OBS_DOCC02 AS OBS
            ON REC.CVE_OBS = OBS.CVE_OBS
        OUTER APPLY (
            SELECT TOP 1 CA.CVE_ALTER
            FROM dbo.CVES_ALTER02 CA
            WHERE CA.CVE_ART = PAR_REC.CVE_ART
            ORDER BY CA.CVE_ALTER
        ) ALT
        OUTER APPLY (
            SELECT STUFF((
                SELECT DISTINCT ', ' + P.NOMBRE
                FROM dbo.PRVPROD02 PP
                INNER JOIN dbo.PROV02 P ON PP.CVE_PROV = P.CLAVE
                WHERE PP.CVE_ART = PAR_REC.CVE_ART
                FOR XML PATH(''), TYPE
            ).value('.', 'NVARCHAR(MAX)'), 1, 2, '') AS PROVEEDOR
        ) PROV
        WHERE REC.STATUS = 'E'
          AND REC.FECHA_DOC BETWEEN :fecha_inicio AND :fecha_final
        ORDER BY REC.FECHA_DOC DESC, REC.CVE_DOC, PAR_REC.NUM_PAR
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':fecha_inicio' => $inicio->format('Ymd H:i:s'),
        ':fecha_final' => $final->format('Ymd H:i:s'),
    ]);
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
