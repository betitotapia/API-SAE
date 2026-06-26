<?php
// process_altas.php
require_once "includes/auth.php";
require_admin();
ob_start();
header('Content-Type: application/json; charset=utf-8');

register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (ob_get_length()) ob_clean();
        echo json_encode([
            'ok' => false,
            'error' => 'FATAL: '.$err['message'],
            'file' => $err['file'],
            'line' => $err['line'],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
});

ini_set('display_errors', 0);
error_reporting(E_ALL);
set_time_limit(1500);

// ====== CONFIG CONEXIÓN SAE ======
$contraseña       = "SAE123@";
$usuario          = "USER_SAE";
$nombreBaseDeDatos= "SAE800EMPRESA02";
$rutaServidor     = "SVR-SUMED";

// ====== HELPERS ======
function out_json($payload) {
    if (ob_get_length()) ob_clean();
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function clean_utf8($s) {
    $s = trim((string)$s);
    // normaliza encoding
    $s = mb_convert_encoding($s, 'UTF-8', 'UTF-8, Windows-1252, ISO-8859-1');
    // quita BOM si viene pegado
    $s = preg_replace('/\x{FEFF}/u', '', $s);
    // elimina bytes inválidos
    $s = iconv('UTF-8', 'UTF-8//IGNORE', $s);
    return trim($s);
}

function detect_delimiter($filePath) {
    $sample = file_get_contents($filePath, false, null, 0, 4096);
    if ($sample === false) return ',';
    $commas = substr_count($sample, ',');
    $semis  = substr_count($sample, ';');
    return ($semis > $commas) ? ';' : ',';
}

// ====== VALIDACIONES BÁSICAS ======
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    out_json(['ok'=>false, 'error'=>'Método no permitido.']);
}

if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
    out_json(['ok'=>false, 'error'=>'No se recibió el archivo CSV o hubo error de carga.']);
}

$onExists = $_POST['on_exists'] ?? 'skip'; // skip | update
if (!in_array($onExists, ['skip','update'], true)) $onExists = 'skip';

// ====== CONEXIÓN PDO SQLSRV (UTF-8) ======
try {
    $pdo = new PDO(
        "sqlsrv:Server=$rutaServidor;Database=$nombreBaseDeDatos",
        $usuario,
        $contraseña,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
        ]
    );
} catch (Throwable $e) {
    out_json(['ok'=>false, 'error'=>'Error conexión SQL: '.$e->getMessage()]);
}

// ====== LECTURA CSV ======
$tmp = $_FILES['csv_file']['tmp_name'];
$delim = detect_delimiter($tmp);

$handle = fopen($tmp, 'r');
if (!$handle) {
    out_json(['ok'=>false, 'error'=>'No se pudo abrir el CSV.']);
}

$rowsOut = [];
$summary = ['total'=>0,'inserted'=>0,'exists'=>0,'updated'=>0,'errors'=>0];

try {
    // Preparar statements (mejor performance)
    $qExists = $pdo->prepare("SELECT CVE_ART FROM INVE02 WHERE CVE_ART = :sku");

    $qInsert = $pdo->prepare("
        INSERT INTO INVE02 (
            CVE_ART, DESCR, UNI_MED, UNI_EMP, TIP_COSTEO, NUM_MON,
            COSTO_PROM, ULT_COSTO, TIPO_ELE, UNI_ALT, FAC_CONV, APART,
            CON_LOTE, CON_PEDIMENTO, PESO, VOLUMEN, CVE_ESQIMPU, BLK_CST_EXT,
            STATUS, APL_MAN_IMP, APL_MAN_IEPS
        ) VALUES (
            :sku, :descr, 'pz', 1, 'K', 1,
            :costo, :costo2, 'K', 'pz', 1, 0,
            'N', 'N', 0, 0, 1, 'N',
            'A', 1, 'C'
        )
    ");

    $qUpdate = $pdo->prepare("
        UPDATE INVE02
        SET DESCR = :descr,
            COSTO_PROM = :costo,
            ULT_COSTO = :costo2
        WHERE CVE_ART = :sku
    ");

    $rowNum = 0;
    while (($data = fgetcsv($handle, 0, $delim)) !== false) {
        $rowNum++;

        // Si viene línea vacía
        if (!$data || count($data) === 0) continue;

        // detectar header típico
        $first = strtolower(trim((string)($data[0] ?? '')));
        if ($rowNum === 1 && in_array($first, ['sku','cve_art','clave','codigo'], true)) {
            continue; // saltar encabezado
        }

        $skuRaw   = $data[0] ?? '';
        $descrRaw = $data[1] ?? '';
        $costoRaw = $data[2] ?? '0';

        $sku   = clean_utf8($skuRaw);
        $descr = clean_utf8($descrRaw);

        // costo: soporta "1,234.56" o "1234.56"
        $costoRaw = str_replace(['$', ' '], '', (string)$costoRaw);
        $costoRaw = str_replace(',', '', $costoRaw);
        $costo = (float)$costoRaw;

        if ($sku === '') continue;

        $summary['total']++;

        try {
            $qExists->execute(['sku' => $sku]);
            $exists = $qExists->fetchColumn();

            if ($exists) {
                if ($onExists === 'update') {
                    $qUpdate->execute([
                        'sku' => $sku,
                        'descr' => $descr,
                        'costo' => $costo,
                        'costo2' => $costo,
                    ]);
                    $summary['updated']++;
                    $rowsOut[] = ['row'=>$rowNum, 'sku'=>$sku, 'status'=>'ACTUALIZADO', 'message'=>'Actualizado (descr/costo).'];
                } else {
                    $summary['exists']++;
                    $rowsOut[] = ['row'=>$rowNum, 'sku'=>$sku, 'status'=>'EXISTE', 'message'=>'SKU ya existe (omitido).'];
                }
            } else {
                $qInsert->execute([
                    'sku'    => $sku,
                    'descr'  => $descr,
                    'costo'  => $costo,
                    'costo2' => $costo,
                ]);

                $summary['inserted']++;
                $rowsOut[] = ['row'=>$rowNum, 'sku'=>$sku, 'status'=>'INSERTADO', 'message'=>'Insertado correctamente.'];
            }
        } catch (Throwable $eRow) {
            $summary['errors']++;
            $rowsOut[] = ['row'=>$rowNum, 'sku'=>$sku, 'status'=>'ERROR', 'message'=>$eRow->getMessage()];
        }
    }

    fclose($handle);

    out_json([
        'ok' => true,
        'summary' => $summary,
        'rows' => $rowsOut
    ]);

} catch (Throwable $e) {
    if (is_resource($handle)) fclose($handle);
    out_json(['ok'=>false, 'error'=>$e->getMessage()]);
}
