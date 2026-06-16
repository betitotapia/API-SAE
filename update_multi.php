<?php

include_once "conexion.php";


// Ruta al archivo CSV
$archivo_csv = 'update_multi.csv';

// Abrir el archivo CSV
if (($handle = fopen($archivo_csv, "r")) !== FALSE) {
    // Iterar sobre cada fila del archivo CSV
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Preparar la consulta SQL de actualización
        $sql = "UPDATE MULT01 SET EXIST = :EXIST WHERE CVE_ALM=87 AND  CVE_ART = :CVE_ART";

        // Preparar los datos a insertar en la consulta
        $parametros = array(
        
            ':CVE_ART' => $data[0], 
            ':EXIST' => 1, 
            

        );

        // Preparar y ejecutar la consulta
        $stmt = $base_de_datos->prepare($sql);
        $stmt->execute($parametros);

        // Manejo de errores
        if ($stmt->rowCount() > 0) {
            echo "Fila con CVE_ART ".$data[0]." actualizada con éxito <br>";
        } else {
            echo "No se pudo actualizar la fila con CVE_ART ".$data[0]."<br>" ;
        }
    }
    // Cerrar el puntero al archivo CSV
    fclose($handle);
} else {
    die("Error al abrir el archivo CSV");
}

?>