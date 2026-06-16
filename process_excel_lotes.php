<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'conexion.php';
 

    if (!isset($_FILES['file']['tmp_name'])) {
        throw new Exception('No se subió ningún archivo.');
        echo"<script>console.log('estamos en el archivo process')</script>";

    // Leer el archivo CSV
    $file = fopen($_FILES['file']['tmp_name'], 'r');
    $ltpdValues = [];

    // Leer cada línea del CSV
    while (($data = fgetcsv($file, 1000, ',')) !== false) {
        // Suponiendo que la columna E_LTPD está en la primera columna del CSV
        $ltpdValues[] = $data[0];
    }
    fclose($file);

    if (empty($ltpdValues)) {
        throw new Exception('No se encontraron valores en la columna E_LTPD.');
    }

    // Filtrar coincidencias en LTPD01
    $placeholders = rtrim(str_repeat('?,', count($ltpdValues)), ',');
    $query = $base_de_datos->prepare("SELECT E_LTPD FROM LTPD01 WHERE E_LTPD IN ($placeholders)");
    $query->execute($ltpdValues);
    $matchesInLTPD01 = $query->fetchAll(PDO::FETCH_COLUMN);

    if (empty($matchesInLTPD01)) {
        $results = [];
        return;
    }

    // Comparar coincidencias con REG_LTPD
    $query = $base_de_datos->prepare("SELECT REG_LTPD FROM REG_LTPD WHERE REG_LTPD IN ($placeholders)");
    $query->execute($matchesInLTPD01);
    $matchesInRegLTPD = $query->fetchAll(PDO::FETCH_COLUMN);

    if (empty($matchesInRegLTPD)) {
        $results = [];
        return;
    }

    // Obtener datos finales de LTPD01
    $placeholders = rtrim(str_repeat('?,', count($matchesInRegLTPD)), ',');
    $query = $base_de_datos->prepare("SELECT CVE_ART, LOTE, CANTIDAD, REG_LTPD, FCHCAD
        FROM LTPD01
        WHERE REG_LTPD IN ($placeholders)
    ");
    $query->execute($matchesInRegLTPD);
    $results = $query->fetchAll(PDO::FETCH_ASSOC);

} 