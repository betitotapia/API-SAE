



<?php
include_once "header.php";
include_once "conexion.php";
$sentencia = $base_de_datos->query("SELECT * FROM   [SAE800EMPRESA01].[dbo].[COMPO01], [SAE800EMPRESA01].[dbo].[PAR_COMPO01], [SAE800EMPRESA01].[dbo].[CVES_ALTER01], [SAE800EMPRESA01].[dbo].[INVE01] WHERE  [SAE800EMPRESA01].[dbo].[COMPO01].[CVE_DOC] = [SAE800EMPRESA01].[dbo].[PAR_COMPO01].[CVE_DOC] AND [SAE800EMPRESA01].[dbo].[PAR_COMPO01].[CVE_ART]= [SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ART] AND [SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ART]=[SAE800EMPRESA01].[dbo].[INVE01].[CVE_ART] ORDER BY [SAE800EMPRESA01].[dbo].[COMPO01].[FECHA_DOC] ASC");
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

 

?>
<body>

<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
		<h1>Reporte de Costos por Ordenes de Compra</h1>
		<a href="./excel_costos.php" style="" class="btn small green z-depth-2" target="_blank" >Descargar Reporte Excel</a>
		
		<br>
		<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>FECHA DOCUMENTO</th>
                        <th>DOCUMENTO</th>
                        <th>PROVEDOR</th>
                        <th>SKU</th>
						<th>REFERENCIA</th>
						<th>DESCRIPCION</th>
						<th>CANTIDAD</th>
						<th>UNIDAD</th>
                        <th>COSTO</th>
						
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($productos as $producto){ ?>
						<tr>
                            <td><?php 
                            $date_doc=date_create($producto->FECHA_DOC);
                            echo date_format($date_doc,"d/m/Y"); ?></td>
                            <td><?php echo $producto->CVE_DOC ?></td>
                            <td><?php 
                            $sku=$producto->CVE_ART;
                             $sentencia = $base_de_datos->query("SELECT * FROM [SAE800EMPRESA01].[dbo].[PRVPROD01], [SAE800EMPRESA01].[dbo].[PROV01] WHERE [SAE800EMPRESA01].[dbo].[PRVPROD01].CVE_PROV = [SAE800EMPRESA01].[dbo].[PROV01].CLAVE AND [SAE800EMPRESA01].[dbo].[PRVPROD01].CVE_ART='".$sku."'");
                            $claves= $sentencia->fetchAll(PDO::FETCH_OBJ);
							foreach($claves as $clave){
								echo $clave->NOMBRE;
							}
                            ?></td>
							<td><?php echo $producto->CVE_ART ?></td>
                            <td style="font-weight: 600;"><?php echo $producto->CVE_ALTER ?></td>
                            <td><?php echo $producto->DESCR ?></td>
                            <td><?php echo $producto->CANT ?></td>
                            <td><?php echo $producto->UNI_MED ?></td>
							<td><?php 
							$dinero= number_format($producto->COST,2);
							echo "$".$dinero?></td>
							
							<!--<td><a class="btn btn-warning" href="<?php //echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>-->
							<!--<td><a class="btn btn-danger" href="<?php //echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td>-->
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
</div>
<script>
		var tabla = document.querySelector("#myTable");
		var dataTable = new DataTable(tabla);
	</script>
	</body>

</html>