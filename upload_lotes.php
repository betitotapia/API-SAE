<?php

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
            $cantidad = $data[1];       // Columna CANTIDAD

            // Validar valores de las columnas
            if (!empty($cve_art) && is_numeric($cantidad)) {
                try {
                    // Obtener la cantidad actual en la tabla MULT01
                    $querySelect = "SELECT * FROM INVE01 WHERE CVE_ART = :cve_art ";
                    $stmtSelect = $pdo->prepare($querySelect);
                    $stmtSelect->execute([
                        ':cve_art' => $cve_art
                    ]);

                    $row = $stmtSelect->fetch(PDO::FETCH_ASSOC);

                    if ($row) {
                        // Calcular la nueva cantidad
                        $nuevaCantidad = $row['EXIST'] + $cantidad;

                        // Actualizar la cantidad en MULT01
                        $queryUpdate = "UPDATE INVE01 SET EXIST = :nueva_cantidad 
                                        WHERE CVE_ART = :cve_art ";
                        $stmtUpdate = $pdo->prepare($queryUpdate);
                        $stmtUpdate->execute([
                            ':nueva_cantidad' => $nuevaCantidad,
                            ':cve_art' => $cve_art
                        ]);

                        // Verificar si se realizó la actualización
                        $status = $stmtUpdate->rowCount() > 0 ? "Actualizado" : "Error en actualización";
                    } else {
                        $status = "Error: Registro no encontrado";
                        $nuevaCantidad = "N/A";
                    }

                    // Agregar resultado al array
                    $resultados[] = [
                        'CVE_ART' => $cve_art,
                        'CANTIDAD_SUMADA' => $nuevaCantidad,
                        'Status' => $status
                    ];

                } catch (PDOException $e) {
                    $resultados[] = [
                        'CVE_ART' => $cve_art,
                        'CANTIDAD_SUMADA' => 0,
                        'Status' => "Error: " . $e->getMessage()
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
        $pdo = new PDO("sqlsrv:Server=localhost;Database=SAE800EMPRESA01", "USER_SAE", "SAE123@");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Llamar a la función para procesar el archivo CSV y obtener los resultados
        $resultados = actualizarExistenciasDesdeCSV($nombreArchivo, $pdo);

        // Devolver los resultados como JSON
        header('Content-Type: application/json');
        echo json_encode($resultados);

    } catch (PDOException $e) {
        echo json_encode([
            "Status" => "Error de conexión: " . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        "Status" => "Error al subir el archivo."
    ]);
}
?>
