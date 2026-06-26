<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/auth.php';
auth();

try {
    $pdo = db();
    $q = trim($_GET['q'] ?? '');
    $limit = (int)($_GET['limit'] ?? 0);
    $params = [];

    if ($limit < 1 || $limit > 500) {
        $limit = $q === '' ? 0 : 100;
    }

    $top = $limit > 0 ? "TOP $limit" : '';
    $where = '';

    if ($q !== '') {
        $where = "
            WHERE I.CVE_ART LIKE :q_cve_art
               OR I.DESCR LIKE :q_descr
        ";
        $params[':q_cve_art'] = '%' . $q . '%';
        $params[':q_descr'] = '%' . $q . '%';
    }

    $sql = "
        SELECT $top
            I.CVE_ART,
            I.DESCR,
            I.EXIST,
            ISNULL(PXR.TOTAL_PXR, 0) AS TOTAL_PXR,
            ISNULL(OC.ORDENES_COMPRA, '') AS ORDENES_COMPRA,
            ISNULL(PR.PROVEEDORES, '') AS PROVEEDORES
        FROM dbo.INVE02 I

        OUTER APPLY (
            SELECT SUM(ISNULL(P.PXR, 0)) AS TOTAL_PXR
            FROM dbo.PAR_COMPO02 P
            INNER JOIN dbo.COMPO02 C ON P.CVE_DOC = C.CVE_DOC
            WHERE P.CVE_ART = I.CVE_ART
              AND ISNULL(P.PXR, 0) > 0
              AND C.STATUS = 'E'
        ) PXR

        OUTER APPLY (
            SELECT STUFF((
                SELECT DISTINCT '<br>' + P2.CVE_DOC
                FROM dbo.PAR_COMPO02 P2
                INNER JOIN dbo.COMPO02 C2 ON P2.CVE_DOC = C2.CVE_DOC
                WHERE P2.CVE_ART = I.CVE_ART
                  AND ISNULL(P2.PXR, 0) > 0
                  AND C2.STATUS = 'E'
                FOR XML PATH(''), TYPE
            ).value('.', 'NVARCHAR(MAX)'), 1, 4, '') AS ORDENES_COMPRA
        ) OC

        OUTER APPLY (
            SELECT STUFF((
                SELECT DISTINCT ', ' + PROV.NOMBRE
                FROM dbo.PRVPROD02 PP
                INNER JOIN dbo.PROV02 PROV ON PP.CVE_PROV = PROV.CLAVE
                WHERE PP.CVE_ART = I.CVE_ART
                FOR XML PATH(''), TYPE
            ).value('.', 'NVARCHAR(MAX)'), 1, 2, '') AS PROVEEDORES
        ) PR

        $where
        ORDER BY I.CVE_ART
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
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
