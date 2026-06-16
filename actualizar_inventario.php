<?php
set_time_limit(1500);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];

    if (($handle = fopen($file, 'r')) !== false) {
        try {

            $contraseña = "SAE123@";
            $usuario = "USER_SAE";
            $nombreBaseDeDatos = "SAE800EMPRESA02";
            $rutaServidor = "SVR-SUMED";
            // Conexión a SQL Server usando PDOs
            $pdo =  new PDO("sqlsrv:server=$rutaServidor;database=$nombreBaseDeDatos", $usuario, $contraseña);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Leer encabezado del CSV
            $header = fgetcsv($handle, 1000, ',');

            // Preparar simulación
            $simulation = isset($_POST['simulate']) && $_POST['simulate'] === '1';

            echo "<table border='1'>
                <tr>
                    <th>CVE_ART</th>
                    <th>CVE_ALM</th>
                    <th>LOTE</th>
                    <th>CANTIDAD</th>
                    <th>RESULTADO</th>
                </tr>";

            // Procesar cada fila del CSV
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                $cve_art = $row[0];
                $lote = $row[1];
                $cve_alm = $row[2];
                $cantidad = (float)$row[3];

                $result = "";
                $error = false;

                try {
                    if (!$simulation) $pdo->beginTransaction();

                    
                    // Verificar existencia en LTPD02
                    $queryCheckLtpd = "SELECT 1 FROM LTPD02 WHERE CVE_ART = ? AND CVE_ALM = ? AND LOTE = ?";
                    $stmt = $pdo->prepare($queryCheckLtpd);
                    $stmt->execute([$cve_art, $cve_alm, $lote]);
                    if ($stmt->fetch()) {
                        // Actualizar LTPD02
                        $queryLtpd = "UPDATE LTPD02 SET CANTIDAD =  ? WHERE CVE_ART = ? AND CVE_ALM = ? AND LOTE = ?";
                        $stmt = $pdo->prepare($queryLtpd);
                        if (!$simulation) $stmt->execute([$cantidad, $cve_art, $cve_alm, $lote]);
                        $result .= "Actualizado en LTPD02. ";
                    } else {
                        $error = true;
                        $result .= "CVE_ART, CVE_ALM y/o LOTE no encontrado en LTPD02. ";
                    }

                    if (!$simulation) $pdo->commit();
                } catch (Exception $e) {
                    if (!$simulation && $pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    $error = true;
                    $result = "Error: " . $e->getMessage();
                }

                echo "<tr style='background-color: " . ($error ? "#ffcccc" : "#ccffcc") . "'>
                    <td>{$cve_art}</td>
                    <td>{$cve_alm}</td>
                    <td>{$lote}</td>
                    <td>{$cantidad}</td>
                    <td>{$result}</td>
                </tr>";
            }

            echo "</table>";
            fclose($handle);
        } catch (Exception $e) {
            echo "<p>Error: " . $e->getMessage() . "</p>";
        }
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
    <title>Subir y Procesar inventario</title>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="csv_file">Selecciona un archivo CSV:</label>
        <input type="file" name="csv_file" id="csv_file" accept=".csv" required>
        <label for="simulate">Simular:</label>
        <input type="checkbox" name="simulate" id="simulate" value="1">
        <button type="submit">Procesar Archivo</button>
    </form>
</body>
</html>

