<?php
include '../conexion.php';


$sku = $_GET['sku'];
$almacen = $_GET['almacen'];

echo"<script>console.log('".$almacen."')</script> ";
$verificacion=$base_de_datos->prepare("SELECT COUNT(*) FROM MULT01 WHERE CVE_ART = :CVE_ART AND CVE_ALM = :ALMACEN");
$verificacion->bindParam(':CVE_ART', $sku);
$verificacion->bindParam(':ALMACEN', $almacen);
$verificacion->execute();
$existe = $verificacion->fetchColumn();

if($existe>0){
  echo "El producto ya existe en el almacen seleccionado";
}else{
 
  $status="A";
  $exist=0;
  $stmt = $base_de_datos->prepare("INSERT INTO MULT01 (CVE_ART, CVE_ALM,STATUS,EXIST) VALUES (:CVE_ART, :ALMACEN,:STATUS,:EXIST)");
  $stmt->bindParam(':CVE_ART', $sku);
  $stmt->bindParam(':ALMACEN', $almacen);
  $stmt->bindParam(':STATUS', $status);
  $stmt->bindParam(':EXIST', $exist);
  $stmt->execute();

  echo "El producto ha sido agregado correctamente al almacen seleccionado";
}


?>