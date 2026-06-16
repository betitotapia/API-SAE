<?php
set_time_limit(1500);
function actualizarExistenciasDesdeCSV($nombreArchivo, $pdo) {
    $resultados = [];

    // Abrir el archivo CSV en modo lectura
    if (($handle = fopen($nombreArchivo, "r")) !== false) {
        // Saltar la primera fila si tiene encabezados
        fgetcsv($handle);

        // Leer cada fila del archivo CSV
        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            // Asignar valores de cada columna
            $cve_art = $data[0];        // Columna CVE_ART
            $e_ltpd = $data[1];         // Columna E_LTPD

            // Validar valores de las columnas
            if (!empty($cve_art) && !empty($e_ltpd)) {
                try {
                    // Consultar el valor de REG_LTPD en ENLACE_LTPD01
                    $queryEnlace = "SELECT REG_LTPD FROM ENLACE_LTPD01 WHERE E_LTPD = :e_ltpd";
                    $stmtEnlace = $pdo->prepare($queryEnlace);
                    $stmtEnlace->execute([':e_ltpd' => $e_ltpd]);
                    $regLtpdRow = $stmtEnlace->fetch(PDO::FETCH_ASSOC);

                    if ($regLtpdRow) {
                        $regLtpd = $regLtpdRow['REG_LTPD'];

                        // Actualizar la cantidad en LTPD01
                        $queryUpdate = "SELECT LOTE FROM LTPD01 WHERE CVE_ART = :cve_art AND REG_LTPD = :reg_ltpd";
                        $stmtUpdate = $pdo->prepare($queryUpdate);
                        $stmtUpdate->execute([
                            ':cve_art' => $cve_art,
                            ':reg_ltpd' => $regLtpd
                        ]);

                        $loteRow=$stmtUpdate->fetch(PDO::FETCH_ASSOC);
                        $lote=$loteRow['LOTE'];

                        // Verificar si se realizó la actualización
                        $status = $stmtUpdate->rowCount() > 0 ? "Actualizado" : "Error en actualización";
                    } else {
                        $status = "Error: REG_LTPD no encontrado";
                    }

                    // Agregar resultado al array
                    $resultados[] = [
                        'CVE_ART' => $cve_art,
                        'REG_LTPD' => $regLtpd ?? "N/A",
                        'Lote' => $lote ?? "N/A"
                        
                    ];

                } catch (PDOException $e) {
                    $resultados[] = [
                        'CVE_ART' => $cve_art,
                        'REG_LTPD' => "Error",
                        'Lote' => "Error"
                    ];
                }
            }
        }
        fclose($handle);
    }
    return $resultados;
}

// Verificar si el archivo se subió correctamente
if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
    // Guardar temporalmente el archivo en el servidor
    $nombreArchivo = $_FILES['file']['tmp_name'];

    // Conexión a la base de datos con PDO para SQL Server
    try {
        $pdo = new PDO("sqlsrv:Server=SVR-SUMED;Database=SAE800EMPRESA01", "USER_SAE", "SAE123@");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Llamar a la función para procesar el archivo CSV y obtener los resultados
        $resultados = actualizarExistenciasDesdeCSV($nombreArchivo, $pdo);

        // Devolver los resultados como JSON
        header('Content-Type: application/json');
        echo json_encode($resultados);

    } catch (PDOException $e) {
        echo json_encode([
            "error" => "Error de conexión: " . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "error" => "Error al subir el archivo."
    ]);
}
?>
