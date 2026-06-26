<?php
require_once "includes/auth.php";
require_admin();
ini_set('display_errors', 1);
error_reporting(E_ALL);
set_time_limit(1500);
header("Content-Type: application/json; charset=utf-8");

$contraseña = "SAE123@";
$usuario = "USER_SAE";
$nombreBaseDeDatos = "SAE800EMPRESA02";
$rutaServidor = "SVR-SUMED";

try {
    $pdo = new PDO(
        "sqlsrv:server=$rutaServidor;database=$nombreBaseDeDatos",
        $usuario,
        $contraseña,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    // ✅ mode viene desde la vista
    $mode = strtolower(trim($_POST["mode"] ?? $_GET["mode"] ?? "sim")); // default sim
    $isSim = ($mode === "sim" || $mode === "simulacion");

    if (!isset($_FILES["csv_file"]) || $_FILES["csv_file"]["error"] !== UPLOAD_ERR_OK) {
        throw new Exception("No se recibió el archivo CSV o hubo error en la carga.");
    }

    $file = $_FILES["csv_file"]["tmp_name"];
    $handle = fopen($file, "r");
    if ($handle === false) {
        throw new Exception("No se pudo abrir el archivo CSV.");
    }

    // Brincar encabezado
    fgetcsv($handle, 2000, ",");

    // Preparar statements
    $stmtCheck = $pdo->prepare("SELECT 1 FROM INVE02 WHERE CVE_ART = :sku");

    $stmtInsert = $pdo->prepare("
        INSERT INTO INVE02 
        (CVE_ART, DESCR, UNI_MED, UNI_EMP, TIP_COSTEO, NUM_MON, COSTO_PROM, ULT_COSTO, TIPO_ELE,
         UNI_ALT, FAC_CONV, APART, CON_LOTE, CON_PEDIMENTO, PESO, VOLUMEN, CVE_ESQIMPU, BLK_CST_EXT,
         STATUS, APL_MAN_IMP, APL_MAN_IEPS, CVE_PRODSERV, CVE_UNIDAD)
        VALUES
        (:sku, :descr, :unidad2, 1, :tipo_ele2, 1, :costo, :costo2, :tipo_ele,
         :unidad3, 1, 0, :lote, 'N', 0, 0, 1, 'N', 'A', 1, 'C', :cve_sat, :unidad)
    ");

    $detalle = [];
    $totalLeidas = 0;
    $totalOk = 0;
    $totalErrores = 0;

    // ✅ Siempre transacción: sim=ROLLBACK, real=COMMIT
    $pdo->beginTransaction();

    while (($data = fgetcsv($handle, 2000, ",")) !== false) {
        $totalLeidas++;
        $lineaReal = $totalLeidas + 1; // +1 por encabezado

        // Validar columnas
        if (count($data) < 6) {
            $totalErrores++;
            $detalle[] = ["linea" => $lineaReal, "sku" => ($data[0] ?? ""), "estado" => "ERROR: faltan columnas (se esperaban 6)"];
            continue;
        }

        $sku   = trim($data[0]);
        $sku = preg_replace('/^\xEF\xBB\xBF/', '', $sku);
        $descr = trim($data[1]);
        $costo = (float)trim($data[2]);
        $tipo  = strtoupper(trim($data[3])); // P / S / K
        $cveSat = trim($data[4]);
        $unidad = trim($data[5]);

        if ($sku === "") {
            $totalErrores++;
            $detalle[] = ["linea" => $lineaReal, "sku" => "", "estado" => "ERROR: SKU vacío"];
            continue;
        }

        // Encoding (para evitar �)
        $descr = mb_convert_encoding($descr, "UTF-8", "Windows-1252, ISO-8859-1, UTF-8");

        // Mapeo tipo y lote (K = Kit)
        if ($tipo === "P") {
            $tipoEle = "P";
            $lote = "S";
        } elseif ($tipo === "S") {
            $tipoEle = "S";
            $lote = "N";
        } else {
            $tipoEle = "K";
            $lote = "N";
        }

        // Existe?
        $stmtCheck->execute([":sku" => $sku]);
        if ($stmtCheck->fetchColumn()) {
            $totalErrores++;
            $detalle[] = ["linea" => $lineaReal, "sku" => $sku, "estado" => "ERROR: YA EXISTE"];
            continue;
        }

        // Insert
        $stmtInsert->execute([
            ":sku"      => $sku,
            ":descr"    => $descr,
            ":costo"    => $costo,
            ":costo2"   => $costo,
            ":tipo_ele" => $tipoEle,
            ":lote"     => $lote,
            ":cve_sat"  => $cveSat,
            ":unidad"   => $unidad,
            ":unidad2"  => $unidad,
            ":tipo_ele2" => $tipoEle,
            ":unidad3"  => $unidad
            ]);
                    

        $totalOk++;
        $detalle[] = [
            "linea" => $lineaReal,
            "sku" => $sku,
            "estado" => $isSim ? "SIMULADO (se insertaría)" : "INSERTADO"
        ];
    }

    fclose($handle);

    if ($isSim) {
        $pdo->rollBack();
        echo json_encode([
            "status" => "OK",
            "modo" => "SIMULACION",
            "mensaje" => "Simulación completada: NO se guardó nada (ROLLBACK aplicado).",
            "total_leidas" => $totalLeidas,
            "total_ok" => $totalOk,
            "total_errores" => $totalErrores,
            "detalle" => $detalle
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $pdo->commit();
    echo json_encode([
        "status" => "OK",
        "modo" => "PRODUCCION",
        "mensaje" => "Producción completada: cambios guardados (COMMIT aplicado).",
        "total_leidas" => $totalLeidas,
        "total_ok" => $totalOk,
        "total_errores" => $totalErrores,
        "detalle" => $detalle
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();

    http_response_code(500);
    echo json_encode([
        "status" => "ERROR",
        "mensaje" => "Error. Si se alcanzó a iniciar transacción, se aplicó ROLLBACK.",
        "error" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
