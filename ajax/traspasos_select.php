<?php
header('Content-Type: application/json');
include_once "../conexion.php";

    $stmt = $base_de_datos->prepare("SELECT CVE_ALM, DESCR FROM ALMACENES02");
     $stmt->execute();
    $almacenes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($almacenes);

