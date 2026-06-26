<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/auth.php';
auth();

function sae_column_exists(PDO $pdo, string $table, string $column): bool
{
    $stmt = $pdo->prepare("
        SELECT 1
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = 'dbo'
          AND TABLE_NAME = ?
          AND COLUMN_NAME = ?
    ");
    $stmt->execute([$table, $column]);

    return (bool)$stmt->fetchColumn();
}

function sae_first_existing_column(PDO $pdo, string $alias, string $table, array $columns, string $fallback = 'NULL'): string
{
    foreach ($columns as $column) {
        if (sae_column_exists($pdo, $table, $column)) {
            return $alias . '.' . $column;
        }
    }

    return $fallback;
}

try {
    $pdo = db();
    $fechaInicio = trim($_GET['f_inicio'] ?? '');
    $fechaFinal = trim($_GET['f_final'] ?? '');
    $q = trim($_GET['q'] ?? '');
    $status = trim($_GET['status'] ?? '');
    $limit = (int)($_GET['limit'] ?? 500);

    if ($limit < 1) {
        $limit = 500;
    }

    if ($limit > 5000) {
        $limit = 5000;
    }

    $where = [];
    $params = [];

    if ($fechaInicio !== '') {
        $inicio = new DateTime($fechaInicio);
        $where[] = 'COMPRA.FECHA_DOC >= :fecha_inicio';
        $params[':fecha_inicio'] = $inicio->format('Ymd H:i:s');
    }

    if ($fechaFinal !== '') {
        $final = new DateTime($fechaFinal);
        $final->setTime(23, 59, 59);
        $where[] = 'COMPRA.FECHA_DOC <= :fecha_final';
        $params[':fecha_final'] = $final->format('Ymd H:i:s');
    }

    if ($status !== '') {
        $where[] = 'COMPRA.STATUS = :status';
        $params[':status'] = $status;
    }

    if ($q !== '') {
        $qUpper = function_exists('mb_strtoupper') ? mb_strtoupper($q, 'UTF-8') : strtoupper($q);
        $where[] = "(
            UPPER(COMPRA.CVE_DOC) LIKE :q_doc
            OR UPPER(COMPRA.SU_REFER) LIKE :q_su_ref
            OR UPPER(PAR_COMPRA.CVE_ART) LIKE :q_art
            OR UPPER(INVE.DESCR) LIKE :q_descr
            OR UPPER(ISNULL(ALT.CVE_ALTER, '')) LIKE :q_alter
        )";
        $like = '%' . $qUpper . '%';
        $params[':q_doc'] = $like;
        $params[':q_su_ref'] = $like;
        $params[':q_art'] = $like;
        $params[':q_descr'] = $like;
        $params[':q_alter'] = $like;
    }

    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $fechaCreacion = sae_first_existing_column($pdo, 'COMPRA', 'COMPO02', ['FECHAELAB', 'FECHA_DOC']);
    $fechaCancelacion = sae_first_existing_column($pdo, 'COMPRA', 'COMPO02', [
        'FECHA_CANCELA',
        'FECHA_CANCEL',
        'FECHA_CAN',
        'FECHA_CANCELACION',
    ]);

    $recepcionLink = '';
    $linkCandidates = [
        ['table' => 'COMPR02', 'alias' => 'REC', 'column' => 'DOC_ANT'],
        ['table' => 'COMPR02', 'alias' => 'REC', 'column' => 'CVE_DOC_ANT'],
        ['table' => 'COMPR02', 'alias' => 'REC', 'column' => 'CVE_DOC_ORIG'],
        ['table' => 'COMPR02', 'alias' => 'REC', 'column' => 'CVE_DOC_OC'],
        ['table' => 'PAR_COMPR02', 'alias' => 'PAR_REC', 'column' => 'DOC_ANT'],
        ['table' => 'PAR_COMPR02', 'alias' => 'PAR_REC', 'column' => 'CVE_DOC_ANT'],
        ['table' => 'PAR_COMPR02', 'alias' => 'PAR_REC', 'column' => 'CVE_DOC_ORIG'],
        ['table' => 'PAR_COMPR02', 'alias' => 'PAR_REC', 'column' => 'CVE_DOC_OC'],
    ];

    foreach ($linkCandidates as $candidate) {
        if (sae_column_exists($pdo, $candidate['table'], $candidate['column'])) {
            $recepcionLink = "AND {$candidate['alias']}.{$candidate['column']} = COMPRA.CVE_DOC";
            break;
        }
    }

    $fechaRecepcionApply = $recepcionLink !== ''
        ? "
        OUTER APPLY (
            SELECT MIN(REC.FECHA_DOC) AS FECHA_RECEPCION
            FROM dbo.COMPR02 REC
            INNER JOIN dbo.PAR_COMPR02 PAR_REC ON PAR_REC.CVE_DOC = REC.CVE_DOC
            WHERE REC.STATUS = 'E'
              AND PAR_REC.CVE_ART = PAR_COMPRA.CVE_ART
              $recepcionLink
        ) RECEP
        "
        : "
        OUTER APPLY (
            SELECT CAST(NULL AS datetime) AS FECHA_RECEPCION
        ) RECEP
        ";

    $sql = "
        SELECT TOP $limit
            $fechaCreacion AS FECHA_CREACION,
            COMPRA.FECHA_DOC AS FECHA_DOCUMENTO,
            RECEP.FECHA_RECEPCION,
            $fechaCancelacion AS FECHA_CANCELACION,
            COMPRA.CVE_DOC,
            COMPRA.SU_REFER,
            COMPRA.STATUS,
            PAR_COMPRA.NUM_PAR,
            PAR_COMPRA.CVE_ART,
            ISNULL(ALT.CVE_ALTER, '') AS CVE_ALTER,
            INVE.DESCR,
            PAR_COMPRA.CANT,
            PAR_COMPRA.PXR,
            INVE.UNI_MED,
            PAR_COMPRA.COST,
            ISNULL(PROV.PROVEEDOR, '') AS PROVEEDOR,
            ISNULL(OBS.STR_OBS, 'SIN OBSERVACIONES') AS OBSERVACIONES
        FROM dbo.COMPO02 COMPRA
        INNER JOIN dbo.PAR_COMPO02 PAR_COMPRA ON PAR_COMPRA.CVE_DOC = COMPRA.CVE_DOC
        INNER JOIN dbo.INVE02 INVE ON PAR_COMPRA.CVE_ART = INVE.CVE_ART
        LEFT JOIN dbo.OBS_DOCC02 OBS ON COMPRA.CVE_OBS = OBS.CVE_OBS
        OUTER APPLY (
            SELECT TOP 1 CA.CVE_ALTER
            FROM dbo.CVES_ALTER02 CA
            WHERE CA.CVE_ART = PAR_COMPRA.CVE_ART
            ORDER BY CA.CVE_ALTER
        ) ALT
        OUTER APPLY (
            SELECT STUFF((
                SELECT DISTINCT ', ' + P.NOMBRE
                FROM dbo.PRVPROD02 PP
                INNER JOIN dbo.PROV02 P ON PP.CVE_PROV = P.CLAVE
                WHERE PP.CVE_ART = PAR_COMPRA.CVE_ART
                FOR XML PATH(''), TYPE
            ).value('.', 'NVARCHAR(MAX)'), 1, 2, '') AS PROVEEDOR
        ) PROV
        $fechaRecepcionApply
        $whereSql
        ORDER BY COMPRA.FECHA_DOC DESC, COMPRA.CVE_DOC, PAR_COMPRA.NUM_PAR
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'ok' => true,
        'total' => count($rows),
        'data' => $rows,
        'meta' => [
            'recepcion_link_detected' => $recepcionLink !== '',
            'limit' => $limit,
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
