<?php

include_once "conexion.php";


// Ruta al archivo CSV
$archivo_csv = 'INSERT_MULTIALMACEN.csv';

// Abrir el archivo CSV
if (($handle = fopen($archivo_csv, "r")) !== FALSE) {
    // Iterar sobre cada fila del archivo CSV
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Verifica si ya existe un registro con el mismo SKU
        $stmt_check = $base_de_datos->prepare("SELECT COUNT(*) FROM MULT01 WHERE CVE_ART = ? AND CVE_ALM = ?");
        $stmt_check->execute([$data[0], $data[1]]);
        $existe = $stmt_check->fetchColumn();
       
        
        // Si no existe, insertar el nuevo registro
        if ($existe == 0) {
          
            // $stmt_uuid = $base_de_datos->query("SELECT UUID FROM MULT01 ORDER BY UUID DESC ");
            // $ultimo_uuid = $stmt_uuid->fetchColumn();
            // $nuevo_uuid = substr($ultimo_uuid,-1);
            // $uuid_u = intval($nuevo_uuid)+1;
            // $id_insert=$
            // Preparar la consulta SQL de inserción
            $sql = "INSERT INTO MULT01 (CVE_ART, CVE_ALM, STATUS, EXIST) VALUES (:cve_art, :cve_alm, :status, :exist)";

            // Preparar los datos a insertar en la consulta
            $parametros = array(
                ':cve_art' => $data[0], 
                ':cve_alm' => $data[1], 
                ':status' => "A", 
                ':exist' => 1,            

            );

            // Preparar y ejecutar la consulta
            $stmt = $base_de_datos->prepare($sql);
            $stmt->execute($parametros);

            // Manejo de errores
            if ($stmt->rowCount() > 0) {
                echo "Fila insertada correctamente.\n";
            } else {
                echo "No se pudo insertar la fila con  SKU: " . $data[0] . "\n";
            }
        } else {
            echo "Ya existe un registro con el SKU: " . $data[0] . ". No se insertó la fila.\n";
        }
    } 
    
    // Cerrar el puntero al archivo CSV
    fclose($handle);
} else {
    die("Error al abrir el archivo CSV");
}
?>