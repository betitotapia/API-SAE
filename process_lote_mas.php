<?php
set_time_limit(1500);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];

    $contraseña = "SAE123@";
    $usuario = "USER_SAE";
    $nombreBaseDeDatos = "SAE800EMPRESA02";
    # Puede ser 127.0.0.1 o el nombre de tu equipo; o la IP de un servidor remoto
    $rutaServidor = "SVR-SUMED";

    if (($handle = fopen($file, 'r')) !== false) {
        $pdo =  new PDO("sqlsrv:server=$rutaServidor;database=$nombreBaseDeDatos", $usuario, $contraseña);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Reading CSV header and rows
        $header = fgetcsv($handle, 1000, ',');

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            $data = array_combine($header, $row);
            $cve_art = $data['CVE_ART'];
            $lote = $data['LOTE'];
            $cve_alm = $data['CVE_ALM'];
            $fchcaduc = $data['FCHCADUC'];
            $cantidad = $data['CANTIDAD'];
            $reg_ltpd = $data['REG_LTPD'];
            $status = $data['STATUS'];

            // Check if record exists
            $query = "SELECT STATUS FROM LTPD02 WHERE CVE_ART = ? AND LOTE = ? AND CVE_ALM = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$cve_art, $lote, $cve_alm]);

            if ($stmt->rowCount() > 0) {
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                echo "<p>{$cve_art}, {$lote}, {$cve_alm}: {$result['STATUS']} - YA EXISTE</p>";
            } else {
                try {
                    $pdo->beginTransaction();

                    // Insert into LTPD02
                    $insertLTPD02 = "INSERT INTO LTPD02 (CVE_ART, LOTE, CVE_ALM, FCHCADUC, CANTIDAD, REG_LTPD, STATUS) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $pdo->prepare($insertLTPD02);
                    $stmt->execute([$cve_art, $lote, $cve_alm, $fchcaduc, $cantidad, $reg_ltpd, $status]);

                    // Get the last inserted REG_LTPD
                    $insertEnlaceLTPD02 = "INSERT INTO ENLACE_LTPD02 (E_LTPD01, REG_LTPD, CANTIDAD, PXRS) 
                                          VALUES ((SELECT COALESCE(MAX(E_LTPD01), 0) + 1 FROM ENLACE_LTPD02), ?, 0, 0)";
                    $stmt = $pdo->prepare($insertEnlaceLTPD02);
                    $stmt->execute([$reg_ltpd]);

                    $pdo->commit();

                    echo "<p>{$cve_art}, {$lote}, {$cve_alm}: INSERTADO CORRECTAMENTE</p>";
                } catch (Exception $e) {
                    $pdo->rollBack();
                    echo "<p>{$cve_art}, {$lote}, {$cve_alm}: NO SE INSERTO</p>";
                }
            }
        }

        fclose($handle);
    } else {
        echo "<p>Error al abrir el archivo CSV.</p>";
    }
}
?>
