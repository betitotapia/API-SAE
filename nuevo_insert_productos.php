<?php
include_once "conexion.php";

try {
    // Conexión a la base de datos con PDO
    // $pdo = new PDO($dsn, $username, $password);
    // $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Ruta al archivo CSV
    $csvFile = 'ruta_al_archivo.csv';

    // Abrir el archivo CSV
    if (($handle = fopen($csvFile, 'r')) !== FALSE) {
        // Leer la primera fila del CSV (cabeceras)
        $header = fgetcsv($handle, 1000, ',');

        // Preparar las consultas de inserción
        $sqlInve01 = "INSERT INTO INVE01 (CVE_ART, DESCR, TIPO_ELE, COSTO_PROM, ULT_COSTO, CON_LOTE) VALUES (:CVE_ART, :DESCR, :TIPO_ELE, :COSTO_PROM, :ULT_COSTO, :CON_LOTE)";
        $stmtInve01 = $pdo->prepare($sqlInve01);

        $sqlCvesAlter01 = "INSERT INTO CVES_ALTER01 (CVE_ART, CVE_ALTER) VALUES (:CVE_ART, :CVE_ALTER)";
        $stmtCvesAlter01 = $pdo->prepare($sqlCvesAlter01);

        // Leer cada fila del CSV
        while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
            // Asociar los valores de las columnas a las variables
            $CVE_ART = $data[0];
            $DESCR = $data[1];
            $TIPO_ELE = $data[2];
            $COSTO_PROM = $data[3];
            $ULT_COSTO = $data[4];
            $CON_LOTE = $data[5];
            $CVE_ALTER = $data[6];

            // Ejecutar la inserción en INVE01
            $stmtInve01->execute([
                ':CVE_ART' => $CVE_ART,
                ':DESCR' => $DESCR,
                ':TIPO_ELE' => $TIPO_ELE,
                ':COSTO_PROM' => $COSTO_PROM,
                ':ULT_COSTO' => $ULT_COSTO,
                ':CON_LOTE' => $CON_LOTE
            ]);

            // Ejecutar la inserción en CVES_ALTER01
            $stmtCvesAlter01->execute([
                ':CVE_ART' => $CVE_ART,
                ':CVE_ALTER' => $CVE_ALTER
            ]);
        }

        // Cerrar el archivo CSV
        fclose($handle);

        echo "Datos insertados correctamente.";
    } else {
        echo "Error al abrir el archivo CSV.";
    }
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>