<?php

include_once "conexion.php";


// Ruta al archivo CSV
$archivo_csv = 'prueba_update.csv';

// Abrir el archivo CSV
if (($handle = fopen($archivo_csv, "r")) !== FALSE) {
    // Iterar sobre cada fila del archivo CSV
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Preparar la consulta SQL de actualización
        $sql = "UPDATE LTPD01 SET CANTIDAD = :CANTIDAD WHERE CVE_ALM=1 AND  CVE_ART = :CVE_ART AND LOTE=:LOTE";

        // Preparar los datos a insertar en la consulta
        $parametros = array(
        
            ':CVE_ART' => $data[0], 
            ':LOTE' => $data[1], 
            ':CANTIDAD' => $data[2], 
            

        );

        // Preparar y ejecutar la consulta
        $stmt = $base_de_datos->prepare($sql);
        $stmt->execute($parametros);

        // Manejo de errores
        if ($stmt->rowCount() > 0) {
            echo "Fila actualizada con éxito <br>";
        } else {
            echo "No se pudo actualizar la fila con CVE_ART ".$data[0]."y LOTE".$data[1]."<br>" ;
        }
    }
    // Cerrar el puntero al archivo CSV
    fclose($handle);
} else {
    die("Error al abrir el archivo CSV");
}

?>