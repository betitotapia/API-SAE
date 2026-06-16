<?php

include_once "conexion.php";


// Ruta al archivo CSV
$archivo_csv = 'insert_productos.csv';

// Abrir el archivo CSV
if (($handle = fopen($archivo_csv, "r")) !== FALSE) {
    // Iterar sobre cada fila del archivo CSV
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Verifica si ya existe un registro con el mismo SKU
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM INVE01 WHERE CVE_ART = ?");
        $stmt_check->execute([$data[0]]);
        $existe = $stmt_check->fetchColumn();
        // Verifica si ya existe un registro con la misma REFERENCIA
        $stmt_check2 = $pdo->prepare("SELECT COUNT(*) FROM CVES_ALTER01 WHERE CVE_ALTER = ?");
        $stmt_check2->execute([$data[1]]);
        $existe2 = $stmt_check2->fetchColumn();
        
        // Si no existe, insertar el nuevo registro
        if ($existe == 0) {
           if ($existe2 == 0) {
            // Preparar la consulta SQL de inserción
            $sql = "INSERT INTO tabla (CVE_ART, columna2) VALUES (:cve_art, :columna2)";

            // Preparar los datos a insertar en la consulta
            $parametros = array(
                ':cve_art' => $data[0], 
                ':cve_alter' => $data[1], 
                ':descr' => $data[2],
                ':lote' => $data[3],  
                ':costo_promedio' => $data[1],
                ':ultimo_costo' => $data[1],  

            );

            // Preparar y ejecutar la consulta
            $stmt = $pdo->prepare($sql);
            $stmt->execute($parametros);

            // Manejo de errores
            if ($stmt->rowCount() > 0) {
                echo "Fila insertada correctamente.\n";
            } else {
                echo "No se pudo insertar la fila. ID: " . $data[0] . "\n";
            }
        } else {
            echo "Ya existe un registro con el CVE_ART: " . $data[0] . ". No se insertó la fila.\n";
        }
    } else{
        echo "Ya existe un registro con la clave alterna: " . $data[1] . ". No se insertó la fila.\n";
    }
    }
    // Cerrar el puntero al archivo CSV
    fclose($handle);
} else {
    die("Error al abrir el archivo CSV");
}
?>