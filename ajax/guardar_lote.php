<?php
session_start();
include_once "../conexion.php";

    $almacen = $_GET['almacen'];
    $sku = $_GET['sku'];
    $lote = $_GET['lote'];
    $caducidad = $_GET['caducidad'];
    $formato_fecha = date_create($caducidad);
    $fecha_caducidad=date_format($formato_fecha, 'Y-d-m H:i:s');
    $cantidad = $_GET['cantidad'];

    $comprobacion=$base_de_datos->prepare("SELECT COUNT(*) FROM MULT01 WHERE CVE_ART = :sku AND CVE_ALM = :almacen");
    $comprobacion->bindParam(':sku', $sku);
    $comprobacion->bindParam(':almacen', $almacen);
    $comprobacion->execute();
   echo "<script>console.log('estamos aki')</script>";

    if($comprobacion->fetchColumn()<0){
        echo "El artículo NO existe en el almacen seleccionado";
        exit();
    }else{
        echo "<script>console.log('estamos aki')</script>";
        $base_de_datos->beginTransaction();
        $tabla_control=$base_de_datos->prepare("SELECT * FROM TBLCONTROL01 WHERE ID_TABLA = 48 ");
        $tabla_control->execute();
        $row=$tabla_control->fetch(PDO::FETCH_ASSOC);
        $ultima_cve=$row['ULT_CVE'];
        $nueva_clave=$ultima_cve+1;
        $status='A';

        $insertar=$base_de_datos->prepare("INSERT INTO LTPD01 (CVE_ART, LOTE, CVE_ALM, FCHCADUC, CANTIDAD, REG_LTPD, STATUS) VALUES (:sku, :lote, :almacen, :caducidad, :cantidad, :reg_ltpd,:status)");
        $insertar->bindParam(':sku', $sku);
        $insertar->bindParam(':almacen', $almacen);
        $insertar->bindParam(':lote', $lote);
        $insertar->bindParam(':caducidad', $caducidad);
        $insertar->bindParam(':cantidad', $cantidad);
        $insertar->bindParam('reg_ltpd', $nueva_clave);
        $insertar->bindParam(':status', $status);
        var_dump($insertar);
        $insertar->execute();

        $control=$base_de_datos->prepare("UPDATE TBLCONTROL01 SET ULT_CVE = :nueva_clave WHERE ID_TABLA = 48");
        $control->bindParam(':nueva_clave', $nueva_clave);
        $control->execute();

        $base_de_datos->commit();
        echo "<script>alert('Artículo agregado correctamente')</script>";
   }
