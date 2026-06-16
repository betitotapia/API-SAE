<?php 
include '../conexion.php';
echo"<script>console.log('Consultando...')</script> ";
if(isset($_GET['sku']) && isset($_GET['almacen'])){
    $sku = $_GET['sku'];
    $almacen = $_GET['almacen'];
    
    echo"<script>console.log('".$almacen."')</script> ";
    $verificacion=$base_de_datos->prepare("SELECT COUNT(*) FROM MULT01 WHERE CVE_ART = :CVE_ART AND CVE_ALM = :ALMACEN");
    $verificacion->bindParam(':CVE_ART', $sku);
    $verificacion->bindParam(':ALMACEN', $almacen);
    $verificacion->execute();
    $existe = $verificacion->fetchColumn();
    
    if($existe > 0){
        echo "<script>alert('El SKU ya existe en el almacen seleccionado. Puede continuar agregando el lote')</script> ";
    }else{
        echo "El SKU no existe en el almacen seleccionado.Primero debe agregarlo en el almacén";
    }
}
else{
    echo "<script>alert('debes colocar el SKU y el almacén')</script> ";
}

?>