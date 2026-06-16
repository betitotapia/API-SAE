<?php

include_once "conexion.php";


// Ruta al archivo CSV
$archivo_csv = 'prueba_delete.csv';

// Abrir el archivo CSV
if (($handle = fopen($archivo_csv, "r")) !== FALSE) {
    // Iterar sobre cada fila del archivo CSV
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Preparar la consulta SQL de actualización
        $sql = "DELETE FROM LTPD01  WHERE CVE_ALM=1 AND  CVE_ART = :CVE_ART AND LOTE = :LOTE AND REG_LTPD = :REG_LTPD";

        // Preparar los datos a insertar en la consulta
        $parametros = array(
        
            ':CVE_ART' => $data[0], 
            ':LOTE' => $data[1], 
            ':REG_LTPD' => $data[2], 
            

        );

        // Preparar y ejecutar la consulta
        $stmt = $base_de_datos->prepare($sql);
        $stmt->execute($parametros);

        // Manejo de errores
        if ($stmt->rowCount() > 0) {
            echo "Fila  con CVE_ART ".$data[0]." y LOTE ".$data[1]." borrada con éxito <br>";
        } else {
            echo "No se pudo borrar la fila con CVE_ART ".$data[0]."y LOTE ".$data[1]."<br>" ;
        }
    }
    // Cerrar el puntero al archivo CSV
    fclose($handle);
} else {
    die("Error al abrir el archivo CSV");
}

?>