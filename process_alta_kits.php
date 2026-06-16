<?php
set_time_limit(1500);
$contraseña = "SAE123@";
$usuario = "USER_SAE";
//$nombreBaseDeDatos = "SAE800EMPRESA01";
$nombreBaseDeDatos = "SAE800EMPRESA02";
# Puede ser 127.0.0.1 o el nombre de tu equipo; o la IP de un servidor remoto
$rutaServidor = "SVR-SUMED";


try {
    $pdo = new PDO("sqlsrv:server=$rutaServidor;database=$nombreBaseDeDatos", $usuario, $contraseña);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_FILES['csv_file'])) {
        $file = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($file, 'r');
        $result = [];

        function limpiarSku($sku) {
                    // Quitar BOM UTF-8 (común en el primer campo del primer renglón)
                    $sku = preg_replace('/^\xEF\xBB\xBF/', '', $sku);

                    // Convertir NBSP (espacio “raro” de Excel) a espacio normal
                    $sku = str_replace("\xC2\xA0", " ", $sku);

                    // Quitar espacios invisibles comunes (incluye zero-width)
                    $sku = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $sku);

                    // Quitar espacios al inicio/fin
                    $sku = trim($sku);

                    return $sku;
                }

         function limpiarTexto($txt) {
                    $txt = str_replace("\xC2\xA0", " ", $txt);
                    $txt = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $txt);
                    $txt = trim($txt);
                    return $txt;
                }

        if ($handle !== false) {
            // Leer cada línea del archivo CSV
            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                $sku   = limpiarSku($data[0] ?? '');
                $descr = limpiarTexto($data[1] ?? '');
                $costo = floatval($data[2] ?? 0);
               if (!mb_check_encoding($descr, 'UTF-8')) {
                        $descr = mb_convert_encoding($descr, 'UTF-8', 'ISO-8859-1');
                    }

                if ($sku === '') {
                    $estado = "SKU VACIO";
                    $result[] = ['sku' => $sku, 'estado' => $estado];
                    continue;
                }

                if (strlen($sku) > 14) {
                    $estado = "ERROR: SKU EXCEDE 14 (" . strlen($sku) . "): [" . $sku . "]";
                    $result[] = ['sku' => $sku, 'estado' => $estado];
                    continue;
                }
                // Verificar si el SKU existe en la tabla inve01
                $stmt = $pdo->prepare("SELECT CVE_ART FROM INVE02 WHERE CVE_ART = :sku");
                $stmt->execute(['sku' => $sku]);
                $skuExist = $stmt->fetch();

                if ($skuExist) {
                    $estado = "YA EXISTE";
                } else {
                                
                    // Insertar en INVE01D
                    $insertInve01 = $pdo->prepare("INSERT INTO INVE02 
                    (CVE_ART, 
                    DESCR, 
                    UNI_MED, 
                    UNI_EMP, 
                    TIP_COSTEO,
                    NUM_MON, 
                    COSTO_PROM, 
                    ULT_COSTO, 
                    TIPO_ELE, 
                    UNI_ALT, 
                    FAC_CONV, 
                    APART, 
                    CON_LOTE, 
                    CON_PEDIMENTO, 
                    PESO, 
                    VOLUMEN, 
                    CVE_ESQIMPU, 
                    BLK_CST_EXT, 
                    STATUS, 
                    APL_MAN_IMP, 
                    APL_MAN_IEPS)
                    VALUES (:sku,:descr, 'pz', 1, 'P', 1, :costo, :costo2, 'K', 'pz', 1, 0, 'N', 'N', 0, 0, 1, 'N', 'A', 1, 'C')
                    ");

                    $insertInve01->execute(['sku' => $sku,'descr' => $descr, 'costo' => $costo, 'costo2'=> $costo]);

                    // // Si no existe, verificar en la tabla CVES_ALTER01
                    // $stmt = $pdo->prepare("SELECT CVE_ALTER FROM CVES_ALTER01 WHERE CVE_ALTER = :referencia");
                    // $stmt->execute(['referencia' => $referencia]);
                    // $referenciaExist = $stmt->fetch();

                    // if (!$referenciaExist) {
                    //     // Insertar en CVES_ALTER01
                    //     $insertAlter = $pdo->prepare("INSERT INTO CVES_ALTER01 (CVE_ART, CVE_ALTER,TIPO) VALUES (:sku, :referencia,'N')");
                    //     $insertAlter->execute(['sku' => $sku, 'referencia' => $referencia]);

                    

                         $estado = "INSERTADO CORRECTAMENTE";
                    // } else {
                    //     $estado = "REFERENCIA YA EXISTE";
                    // }
                }

                // Agregar resultado al array
                $result[] = [
                    'sku' => $sku,
                    'estado' => $estado
                ];
            }
            fclose($handle);
        }

        // Mostrar resultados
        echo json_encode($result);
    }
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
