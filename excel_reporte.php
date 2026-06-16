
<?php
header("Content-Type: application/xls; charset=iso-8859-1");
header("Content-Disposition: attachment; filename=productos_proveedor.xls");
include_once"conexion.php";
$sentencia = $base_de_datos->query("SELECT CVE_ART, DESCR, TIPO_ELE, EXIST, STATUS FROM  [SAE800EMPRESA02].[dbo].[INVE02] ");
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

 

?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>

<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                       
                        <th>REFERENCIA</th>
                        <th>DESCRIPCIÓN</th>
						<th>EXIST</th>
						<th>PENDIENTES X RECIBIR</th>
						<th>ORDEN DE COMPRA</th>
						<th>PROVEEDOR</th>
						
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($productos as $producto){ ?>
						<tr>

							<td><?php echo $producto->CVE_ART ?></td>
                            <td><?php echo $producto->DESCR ?></td>
							<td><?php
							echo $producto->EXIST;
							?>
							</td>
							<td>
							<?php
								$sql_cve = "SELECT SUM(PXR) AS TOTAL_PXR FROM [SAE800EMPRESA02].[dbo].[PAR_COMPO02] WHERE CVE_ART = ?";
								$stmt = $base_de_datos->prepare($sql_cve);
								$stmt->execute([$producto->CVE_ART]);
								$pendientes = $stmt->fetchAll(PDO::FETCH_OBJ);

								foreach ($pendientes as $pendiente){
									echo $pendiente->TOTAL_PXR;
									
								}?>

							</td>
							<td>
							<?php
								$sql_oc="SELECT CVE_DOC, CVE_ART, PXR FROM [SAE800EMPRESA02].[dbo].[PAR_COMPO02] WHERE CVE_ART= '".$producto->CVE_ART."' AND PXR != 0";
								$result_oc = $base_de_datos->query($sql_oc);
								$compras= $result_oc->fetchAll(PDO::FETCH_OBJ);
								foreach ($compras as $compra){
									echo $compra->CVE_DOC." <br>";
								}?>
							</td>

						    <td><?php 
                            $sku=$producto->CVE_ART;
                            $sentencia = $base_de_datos->query("SELECT * FROM [SAE800EMPRESA02].[dbo].[PRVPROD02], [SAE800EMPRESA02].[dbo].[PROV02] WHERE [SAE800EMPRESA02].[dbo].[PRVPROD02].CVE_PROV = [SAE800EMPRESA02].[dbo].[PROV02].CLAVE AND [SAE800EMPRESA02].[dbo].[PRVPROD02].CVE_ART='".$sku."'");
                            $claves= $sentencia->fetchAll(PDO::FETCH_OBJ);
							foreach($claves as $clave){
								echo $clave->NOMBRE;
							}
                            ?></td>
							
							<!--<td><a class="btn btn-warning" href="<?php //echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>-->
							<!--<td><a class="btn btn-danger" href="<?php //echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td>-->
						</tr>
					<?php } ?>
				</tbody>
			</table>
	

	</body>

</html>