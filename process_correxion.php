<?php

function actualizarExistenciasDesdeCSV($nombreArchivo, $pdo) {
    // Abrir el archivo CSV en modo lectura
    if (($handle = fopen($nombreArchivo, "r")) !== false) {
        // Saltar la primera fila si tiene encabezados
        fgetcsv($handle);

        // Leer cada fila del archivo CSV
        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            // Asignar los valores de cada columna (ajusta los índices según el orden de columnas en tu archivo)
            $sku = $data[0];        // Columna SKU
            $almacen = $data[1];    // Columna Almacen
            $cantidad = $data[2];   // Columna Cantidad

            // Validar valores de las columnas
            if (!empty($sku) && !empty($almacen) && is_numeric($cantidad)) {
                // Restar cantidad en MULT01
                $queryMult01 = "UPDATE MULT01 SET EXIST = EXIST - :cantidad 
                                WHERE CVE_ART = :sku AND CVE_ALM = :almacen";
                $stmtMult01 = $pdo->prepare($queryMult01);
                $stmtMult01->execute([
                    ':cantidad' => $cantidad,
                    ':sku' => $sku,
                    ':almacen' => $almacen,
                ]);

                // Restar cantidad en INVE01
                $queryInve01 = "UPDATE INVE01 SET EXIST = EXIST - :cantidad 
                                WHERE CVE_ART = :sku";
                $stmtInve01 = $pdo->prepare($queryInve01);
                $stmtInve01->execute([
                    ':cantidad' => $cantidad,
                    ':sku' => $sku,
                ]);
            }
        }
        // Cerrar el archivo CSV
        fclose($handle);
    }
    echo "Actualización de existencias completada.";
}

// Verificar si el archivo se subió correctamente
if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
    // Guardar temporalmente el archivo en el servidor
    $nombreArchivo = $_FILES['file']['tmp_name'];

    // Conexión a la base de datos con PDO para SQL Server
    try {
        $pdo = new PDO("sqlsrv:Server=localhost;Database=SAE800EMPRESA01", "USER_SAE", "SAE123@");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Llamar a la función para procesar el archivo CSV
        actualizarExistenciasDesdeCSV($nombreArchivo, $pdo);

    } catch (PDOException $e) {
        echo "Error de conexión: " . $e->getMessage();
    }
} else {
    echo "Error al subir el archivo.";
}
?>
