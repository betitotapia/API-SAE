<?php
include_once "../conexion.php";


$referencia=($_POST['referencia']);
$provedor=trim(($_POST['proveedor']));
$descripcion = substr(($_POST['descripcion']),0,2);
$descripcion = strtoupper($descripcion);

$sentencia = $base_de_datos->query("SELECT * FROM INVE01, CVES_ALTER01 WHERE INVE01.CVE_ART = CVES_ALTER01.CVE_ART AND CVE_ALTER='$referencia'");

$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

?>

<div id="tabla"class="table-responsive">
<div><?php 

if(!empty($productos)){
    echo "esta referencia ya existe"; 

}else{
   echo "Referencia vacia";
   echo"<br>";
   if ($provedor<10 && $provedor>0){
    $valorb="SM00".$provedor.$descripcion;
    echo $valorb;
    //echo "SM00".$provedor.$descripcion;
   }else if($provedor>100 && $provedor<1000){
    $valorb="SM".$provedor.$descripcion;
    echo $valorb;
   // echo "SM".$provedor.$descripcion;
   }else{
    $valorb="SM0".$provedor.$descripcion;
    //echo "SM0".$provedor.$descripcion;
    echo $valorb;
   }
   //$sentencia2=$base_de_datos->query("SELECT MAX(INVE01.CVE_ART) as SKU FROM INVE01 WHERE INVE01.CVE_ART LIKE '%$valorb%'");
   //$sentencia2 = $base_de_datos->query("SELECT * FROM INVE01  WHERE INVE01.CVE_ART LIKE '%$valorb%' AND INVE01.CVE_ART=(SELECT MAX(INVE01.CVE_ART) AS SKU FROM INVE01)");
   $sentencia2 = $base_de_datos->query("SELECT TOP 1 * FROM INVE01  WHERE INVE01.CVE_ART LIKE '%$valorb%' ORDER BY INVE01.CVE_ART ASC");
   $resultados= $sentencia2->fetchAll(PDO::FETCH_OBJ);
}
    ?></div>

			<table class="display" id="myTable">
<thead class="thead-dark">
					<tr>
                        <th>SKU</th>
                        <th>valor buscado</th>
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
                    <?php foreach($resultados as $resultado){ ?>
				
						<tr>
							
							<td><?php echo $resultado['CVE_ART'];?></td>
                            <td><?php echo $valorb;?></td>
							
                            
							<!--<td><a class="btn btn-warning" href="<?php //echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>-->
							<!--<td><a class="btn btn-danger" href="<?php //echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td>-->
						</tr>
                        <? } ?>
				</tbody>
			</table>