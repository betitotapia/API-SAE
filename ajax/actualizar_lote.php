<?php
include '../conexion.php';


$sku = $_GET['sku'];
$almacen = $_GET['almacen'];
$lote = $_GET['lote'];
$cantidad = $_GET['cantidad'];

$verificacion=$base_de_datos->prepare("SELECT COUNT(*) FROM LTPD01 WHERE LOTE=:LOTE AND CVE_ART = :CVE_ART AND CVE_ALM = :ALMACEN");

$verificacion->bindParam(':LOTE', $lote);
$verificacion->bindParam(':CVE_ART', $sku);
$verificacion->bindParam(':ALMACEN', $almacen);
$verificacion->execute();
$existe = $verificacion->fetchColumn();

if($existe<0){
  echo "El producto no existe en el almacen seleccionado";
  exit();


}else{
 
$actualizar=$base_de_datos->prepare("UPDATE LTPD01 SET CANTIDAD = CANTIDAD + :CANTIDAD WHERE LOTE = :LOTE AND CVE_ART = :CVE_ART AND CVE_ALM = :ALMACEN");
$actualizar->bindParam(':CANTIDAD', $cantidad);
$actualizar->bindParam(':LOTE', $lote);
$actualizar->bindParam(':CVE_ART', $sku);
$actualizar->bindParam(':ALMACEN', $almacen);
$actualizar->execute();


  $stmt = $base_de_datos->prepare("UPDATE MULT01 SET EXIST = EXIST + :CANTIDAD WHERE CVE_ART = :CVE_ART AND CVE_ALM = :ALMACEN");
  $stmt->bindParam(':CANTIDAD', $cantidad);
  $stmt->bindParam(':CVE_ART', $sku);
  $stmt->bindParam(':ALMACEN', $almacen);
  $stmt->execute();

  $inve=$base_de_datos->prepare("UPDATE INVE01 SET EXIST = EXIST + :CANTIDAD WHERE CVE_ART = :CVE_ART ");
  $inve->bindParam(':CANTIDAD', $cantidad);
  $inve->bindParam(':CVE_ART', $sku);
  $inve->execute();


  echo "El lote ha sido actualizado correctamente";
}


?>