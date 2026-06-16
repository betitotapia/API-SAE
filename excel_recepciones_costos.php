
<?php
header("Content-Type: application/xls; charset=iso-8859-1");
 header("Content-Disposition: attachment; filename=recepcion_concostos.xls");
include_once"conexion.php";
$sentencia = $base_de_datos->query("SELECT *
  FROM [SAE800EMPRESA02].[dbo].[COMPR02] 
  INNER JOIN  [SAE800EMPRESA02].[dbo].[PAR_COMPR02] 
  ON [SAE800EMPRESA02].[dbo].[COMPR02].CVE_DOC = [SAE800EMPRESA02].[dbo].[PAR_COMPR02].CVE_DOC 
  WHERE PXR=0 ORDER BY FECHA_REC DESC , CVE_ART DESC;");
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
                       
                        <th>CVE_DOC</th>
                        <th>REFERENCIA</th>
						<th>CANTIDAD</th>
						<th>COSTO_UNITARIO</th>
						<th>COSTO TOTAL</th>
						<th>FECHA RECEPCION</th>
                        <th>FECHA PAGO</th>
						
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($productos as $producto){ ?>
						<tr>
                            <td><?php echo $producto->CVE_DOC ?></td>
							<td style="text-align: center;"><?php echo $producto->CVE_ART ?></td>
                            <td style="text-align: center;"><?php echo number_format($producto->CANT,0) ?></td>
                            <td>$<?php echo number_format($producto->COST,2,'.',',')?></td>
                            <td>$<?php echo number_format($producto->TOT_PARTIDA,2,'.',',')?></td>
                            <td><?php echo date("d-m-Y",strtotime($producto->FECHA_REC))?></td>
                            <td><?php echo date("d-m-Y",strtotime($producto->FECHA_PAG))?></td>
							
							
							<!--<td><a class="btn btn-warning" href="<?php //echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>-->
							<!--<td><a class="btn btn-danger" href="<?php //echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td>-->
						</tr>
					<?php } ?>
				</tbody>
			</table>
	<script>
		var tabla = document.querySelector("#myTable");
		var dataTable = new DataTable(tabla);
	</script>

	</body>

</html>