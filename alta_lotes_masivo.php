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
        //$header = fgetcsv($handle, 1000, ',');

        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            
            $cve_art = $data[0];
            $lote = $data[1];
            $fchcaduc_original = $data[2];
            $cve_alm = $data[3];
            $cantidad = $data[4];
            //$reg_ltpd = $data[5];
            $status ="A";

            $date= DateTime::createFromFormat('Y-m-d', $fchcaduc_original);
            $fchcaduc=$date->format('Y-d-m');

            // Check if record exists
            $query = "SELECT STATUS FROM LTPD02 WHERE CVE_ART = ? AND LOTE = ? AND CVE_ALM = ?";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$cve_art, $lote, $cve_alm]);

            if ($stmt->rowCount() > 0) {
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                echo "<p>{$cve_art}, {$lote}, {$cve_alm}: {$result['STATUS']} - YA EXISTE</p>";
            } else {
                try {
                    
                    $select_reg="SELECT MAX(REG_LTPD) AS ULT_REG_LTPD FROM LTPD02";
                    $stmt = $pdo->prepare($select_reg);
                    $stmt->execute();
                    $ultimoRegLTPD = $stmt->fetchColumn();
                    $ultimoRegLTPD = $ultimoRegLTPD + 1;

                    // Insert into LTPD02
                    $insertLTPD02 = "INSERT INTO LTPD02 (CVE_ART, LOTE, CVE_ALM, FCHCADUC, CANTIDAD, REG_LTPD, STATUS) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $pdo->prepare($insertLTPD02);
                    $stmt->execute([$cve_art, $lote, $cve_alm, $fchcaduc, $cantidad, $ultimoRegLTPD, $status]);
                    
                    //$ultimoRegLTPD = $reg_ltpd;

                    // Get the last inserted REG_LTPD
                    $insertEnlaceLTPD02 = "INSERT INTO ENLACE_LTPD02 (E_LTPD, REG_LTPD, CANTIDAD, PXRS) 
                                          VALUES ((SELECT COALESCE(MAX(E_LTPD), 0) + 1 FROM ENLACE_LTPD02), ?, 0, 0)";
                    $stmt = $pdo->prepare($insertEnlaceLTPD02);
                    $stmt->execute([$ultimoRegLTPD]);

                    $stmt = $pdo->query("SELECT MAX(E_LTPD) AS ultimoELTPD FROM ENLACE_LTPD02");
                    $ultimoELTPD = $stmt->fetch(PDO::FETCH_ASSOC)['ultimoELTPD'];


                    echo "<p>{$cve_art}, {$lote}, {$cve_alm}: INSERTADO CORRECTAMENTE</p>";
                } catch (Exception $e) {
                  
                    echo "<p>{$cve_art}, {$lote}, {$cve_alm} ,{$fchcaduc} : NO SE INSERTO</p> $e";
                }
            }
        }
        if ($ultimoRegLTPD !== null) {
            try {
                $updateTblControl02RegLTPD = "UPDATE TBLCONTROL02 SET ULT_CVE = ? WHERE ID_TABLA = 48";
                $stmt = $pdo->prepare($updateTblControl02RegLTPD);
                $stmt->execute([$ultimoRegLTPD]);
                echo "<p>Tabla TBLCONTROL02 actualizada correctamente para ID_TABLA 48 con REG_LTPD: {$ultimoRegLTPD}</p>";
            } catch (Exception $e) {
                echo "<p>Error al actualizar TBLCONTROL02 para ID_TABLA 48: {$e->getMessage()}</p>";
            }
        }

        if ($ultimoELTPD !== null) {
            try {
                $updateTblControl02ELTPD = "UPDATE TBLCONTROL02 SET ULT_CVE = ? WHERE ID_TABLA = 67";
                $stmt = $pdo->prepare($updateTblControl02ELTPD);
                $stmt->execute([$ultimoELTPD]);
                echo "<p>Tabla TBLCONTROL02 actualizada correctamente para ID_TABLA 67 con E_LTPD: {$ultimoELTPD}</p>";
            } catch (Exception $e) {
                echo "<p>Error al actualizar TBLCONTROL02 para ID_TABLA 67: {$e->getMessage()}</p>";
            }
        }


        fclose($handle);
    } else {
        echo "<p>Error al abrir el archivo CSV.</p>";
    }
}
?>


<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Archivo CSV</title>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="csv_file">Selecciona un archivo CSV:</label>
        <input type="file" name="csv_file" id="csv_file" accept=".csv" required>
        <button type="submit">Subir y Procesar</button>
    </form>
</body>
</html>
