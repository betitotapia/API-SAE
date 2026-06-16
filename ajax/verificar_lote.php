<?php
include '../conexion.php';

if ($_GET['lote']!=''){

$lote = $_GET['lote'];
$almacen = $_GET['almacen'];
$sku= $_GET['sku'];

$verificacion=$base_de_datos->prepare("SELECT COUNT(*) FROM LTPD01 WHERE CVE_ART=:CVE_ART AND LOTE = :LOTE AND CVE_ALM = :ALMACEN");
$verificacion->bindParam(':CVE_ART', $sku);
$verificacion->bindParam(':LOTE', $lote);
$verificacion->bindParam(':ALMACEN', $almacen);
$verificacion->execute();
$existe = $verificacion->fetchColumn();
echo"<script>console.log('".$existe."')</script> ";
if($existe > 0){
    echo "<script>alert('El lote ya existe en el almacen seleccionado.')</script> ";
}else{
    echo "<script>alert('El lote no existe en el almacen seleccionado.') </script>  ";
}

}
?>