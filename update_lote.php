<?php


include_once "conexion.php";

// Ruta al archivo CSV
$archivo_csv = 'lotes_update.csv';

// Abrir el archivo CSV
if (($handle = fopen($archivo_csv, "r")) !== FALSE) {
    // Iterar sobre cada fila del archivo CSV
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        // Validar datos del CSV
        if (isset($data[0]) && isset($data[1])) {
            // Preparar la consulta SQL de actualización
            $sql = "UPDATE LTPD01 SET STATUS = :STATUS WHERE REG_LTPD = :REG_LTPD";
            
            // Preparar los datos a insertar en la consulta
            $parametros = array(
                ':STATUS' => $data[0],
                ':REG_LTPD' => $data[1],
            );

            try {
                // Preparar y ejecutar la consulta
                $stmt = $base_de_datos->prepare($sql);
                $stmt->execute($parametros);

                // Manejo de errores
                if ($stmt->rowCount() > 0) {
                    echo "Fila con REG_LTPD {$data[1]} actualizada con éxito <br>";
                } else {
                    echo "No se pudo actualizar la fila con REG_LTPD {$data[1]} <br>";
                }
            } catch (PDOException $e) {
                echo "Error en la actualización: " . $e->getMessage() . "<br>";
            }
        } else {
            echo "Datos incompletos en la fila: " . implode(",", $data) . "<br>";
        }
    }
    // Cerrar el puntero al archivo CSV
    fclose($handle);
} else {
    die("Error al abrir el archivo CSV");
}

// Cerrar la conexión a la base de datos (opcional, dependiendo del método de conexión)
$base_de_datos = null;

?>