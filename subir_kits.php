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
            $cve_prod = $data[1];
            $porcen = floatval($data[2]);
            $cantidad = floatval($data[3]);
            

            // Check if record exists
            $query = "SELECT CVE_ART, CVE_PROD FROM KITS02 WHERE CVE_ART = ? AND CVE_PROD = ? ";
            $stmt = $pdo->prepare($query);
            $stmt->execute([$cve_art, $cve_prod]);

            if ($stmt->rowCount() > 0) {
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                echo "<p>{$cve_art}, {$cve_prod} : YA EXISTE</p>";
            } else {
               

                try {
                  

                //     // Insert into LTPD02
                    $insertLTPD02 = "INSERT INTO KITS02 (CVE_ART, CVE_PROD, PORCEN, CANTIDAD) 
                                    VALUES (?, ?, ?, ?)";
                    $stmt = $pdo->prepare($insertLTPD02);
                    $stmt->execute([$cve_art, $cve_prod, $porcen, $cantidad]);
                    
                   
                    echo "<p>{$cve_art}, {$cve_prod}: INSERTADO CORRECTAMENTE</p>";
                } catch (Exception $e) {
                  
                    echo "<p>{$cve_art}, {$cve_prod}: NO SE INSERTO</p> $e";
                }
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
        <button type="submit">Subir y Procesar KITS</button>
    </form>
</body>
</html>
