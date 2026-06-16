<?php
set_time_limit(1500);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];

    if (($handle = fopen($file, 'r')) !== false) {
        try {

            $contraseña = "SAE123@";
            $usuario = "USER_SAE";
            $nombreBaseDeDatos = "SAE800EMPRESA02";
            # Puede ser 127.0.0.1 o el nombre de tu equipo; o la IP de un servidor remoto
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
                $cve_alm = $row[1];
                $lote = $row[2];
                $caducidad = $row[3];

                $result = "";
                $error = false;

                try {
                    if (!$simulation) $pdo->beginTransaction();

                  
                    // Actualizar LTPD02
                    $queryLtpd = "UPDATE LTPD02 SET FCHCADUC = ? WHERE CVE_ART = ? AND CVE_ALM = ? AND LOTE = ?";
                    $stmt = $pdo->prepare($queryLtpd);
                    if (!$simulation) $stmt->execute([$caducidad, $cve_art, $cve_alm, $lote]);
                    if ($stmt->rowCount() > 0) {
                        $result .= "FECHA Actualizada en LTPD02. ";
                    } else {
                        $error = true;
                        $result .= "Fallo la actualización de fecha en LTPD02. ";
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
                    <td>{$caducidad}</td>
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
    <title>Actualizar caducidades</title>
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
