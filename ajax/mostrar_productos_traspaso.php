<?php
session_start();
include_once "../conexion.php";

if (isset($_POST['sku'])){$sku=$_POST['sku'];}
if (isset($_POST['cantidad'])){$cantidad=$_POST['cantidad'];}
if (isset($_POST['existencia'])){$existencia=$_POST['existencia'];}
if (isset($_POST['lote'])){$lote=$_POST['lote'];}
if (isset($_POST['referencia'])){$referencia=$_POST['referencia'];}
if (isset($_POST['almacen'])){$almacen=$_POST['almacen'];}
if (isset($_POST['reg_ltpd'])){$reg_ltpd=$_POST['reg_ltpd'];}
if(isset($_POST['destino'])){$destino=$_POST['destino'];}
$id_user=session_id();
echo "<script>console.log('".$id_user."')</script>";
//comprobacion de variable ***
//Contiene funcion que conecta a la base de datos
if (isset($_GET['id']) || isset($_GET['lote']))//codigo elimina un elemento del array
{
$id_tmp=$_GET['id'];	
$lote=$_GET['lote'];
$delete = $base_de_datos->prepare("DELETE FROM TRASP01 WHERE CVE_ART = :id_tmp AND LOTE = :lote");
$delete->bindParam(':id_tmp', $id_tmp, PDO::PARAM_STR);
$delete->bindParam(':lote', $lote, PDO::PARAM_STR);
$delete->execute();

}else{


if (!empty($sku) and !empty($cantidad) and !empty($existencia) and !empty($lote) and !empty($referencia) and !empty($almacen) and !empty($reg_ltpd))
{
	$sentencia=$base_de_datos->prepare("SELECT COUNT(*) FROM MULT01 WHERE CVE_ART = :CVE_ART AND CVE_ALM = :ALMACEN");
	$sentencia->bindParam(':CVE_ART', $sku);
	$sentencia->bindParam(':ALMACEN', $destino);
	$sentencia->execute();
if($sentencia->fetchColumn()>0){
	
	$verifica_lote=$base_de_datos->prepare("SELECT COUNT(*) FROM LTPD01 WHERE CVE_ART = :CVE_ART AND LOTE = :LOTE AND CVE_ALM = :ALMACEN");
	$verifica_lote->bindParam(':CVE_ART', $sku);
	$verifica_lote->bindParam(':LOTE', $lote);
	$verifica_lote->bindParam(':ALMACEN', $destino);
	$verifica_lote->execute();
if($verifica_lote->fetchColumn()>0){
	
	$insert=$base_de_datos->prepare("INSERT INTO TRASP01 (CVE_ART, ALMACEN, CVE_ALTER, LOTE, CANTIDAD, EXIST, SESSION_ID, REG_LTPD ) VALUES (:CVE_ART, :ALMACEN,:CVE_ALTER, :LOTE, :CANTIDAD, :EXIST, :SESSION_ID, :REG_LTPD)");
	$insert->bindParam(':CVE_ART', $sku);
	$insert->bindParam(':ALMACEN', $almacen);
	$insert->bindParam(':CVE_ALTER', $referencia);
	$insert->bindParam(':LOTE', $lote);
	$insert->bindParam(':CANTIDAD', $cantidad);
	$insert->bindParam(':EXIST', $existencia);
	$insert->bindParam(':SESSION_ID', $id_user);
	$insert->bindParam(':REG_LTPD', $reg_ltpd);
	$insert->execute();
}else{
    echo "<script>alert('El lote no existe en este almacen')</script>";	
	return false;	
}
}
else{
	echo "<script>alert('El artículo no existe en este almacen, debes darlo de alta primero')</script>";
	return false;
}
	
//echo "<script>console.log('estamos aquí work:".$sku."".$existencia." ".$almacen." ".$cantidad." ".$lote." ".$referencia." almacen ".$almacen." sesion".$session_id."');</script>";
}
	
}

?>
<table class="table table-striped"id="">
<tr class="info">
	<th class='hidden-xs '>SKU</th>
	<th class='text-center'>REFERENCIA</th>
	<th class='text-center'>DESCRIPCIÓN</th>    <!-- se puede cambiar la columna de descripcion por la que se quiera mostrar -->    <!-- se puede cambiar la columna de descripcion por la que se quiera mostrar -->    <!-- se puede cambiar la columna de descripcion por la que se quiera mostrar -->    <!-- se puede cambiar la columna de descripcion por la que se quiera mostrar -->
	<th class='text-center'>ALMACÉN</th>
	<th class='text-center'>LOTE</th>
	<th class='text-center'>CANTIDAD</th>
	<th class='text-center'>ELIMINAR</th>
</tr>
<?php
	
	
	$sentencia=$base_de_datos->query("SELECT INVE01.CVE_ART,INVE01.DESCR, TRASP01.CVE_ART AS SKU, 
	TRASP01.CVE_ALTER, TRASP01.LOTE, TRASP01.ALMACEN, TRASP01.CANTIDAD, TRASP01.EXIST, TRASP01.SESSION_ID, TRASP01.REG_LTPD
	FROM INVE01, TRASP01  WHERE INVE01.CVE_ART = TRASP01.CVE_ART  AND  TRASP01.SESSION_ID = '".$id_user."' ");
	$sentencia->execute();
	while($row=$sentencia->fetch(PDO::FETCH_ASSOC)){
	$id_tmp=$row["SKU"];
	$referencia=$row['CVE_ALTER'];
	$almacen=$row['ALMACEN'];
	$lote=$row['LOTE'];
	$cantidad=$row['CANTIDAD'];
	$nombre_producto=$row['DESCR'];

	
	?>
		<tr>
			<td class=' text-center'><?php echo $id_tmp;?>
			<input type="hidden" id="sku" value="<?php echo $id_tmp;?>">
			</td>
			<td class='text-center'><?php echo $referencia;?>
			<input type="hidden" id="referencia" value="<?php echo $referencia;?>">
			</td>
			<td><?php echo $nombre_producto;?></td>
			<td class='text-center'><?php echo $almacen;?>
			<input type="hidden" id="almacen" value="<?php echo $almacen;?>">	
			<input type="hidden" id="destino" value="<?php echo $destino;?>">	
			</td>
			<td class='text-center'><?php echo $lote;?>
			<input type="hidden" id="lote" value="<?php echo $lote;?>">	
			</td> 
			<td class='text-center'><?php echo $cantidad;?>
			<input type="hidden" id="cantidad" value="<?php echo $cantidad;?>">
			</td>
			<td class='text-center'><a href="#" onclick="eliminar('<?php echo $id_tmp ?>','<?php echo $lote?>' )"><i class="material-icons">delete</i></a></td>
		</tr>		

		<?php }?>
</table>
<?php ?>