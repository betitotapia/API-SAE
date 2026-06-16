
<?php
ini_set('memory_limit', '1200M');
include_once "header.php";
include_once "conexion.php";

$sentencia = $base_de_datos->query("SELECT [SAE800EMPRESA02].[dbo].[MULT02].[CVE_ART], [SAE800EMPRESA02].[dbo].[MULT02].[EXIST],[SAE800EMPRESA02].[dbo].[MULT02].[COMP_X_REC],
[SAE800EMPRESA02].[dbo].[INVE02].[CVE_ART], [SAE800EMPRESA02].[dbo].[INVE02].[DESCR] AS NOMBRE_PRODUCTO,
[SAE800EMPRESA02].[dbo].[ALMACENES02].[CVE_ALM], [SAE800EMPRESA02].[dbo].[ALMACENES02].[DESCR]
FROM  [SAE800EMPRESA02].[dbo].[MULT02] 
JOIN [SAE800EMPRESA02].[dbo].[INVE02] ON [SAE800EMPRESA02].[dbo].[MULT02].[CVE_ART] = [SAE800EMPRESA02].[dbo].[INVE02].[CVE_ART] 
JOIN [SAE800EMPRESA02].[dbo].[ALMACENES02] ON [SAE800EMPRESA02].[dbo].[MULT02].[CVE_ALM] = [SAE800EMPRESA02].[dbo].[ALMACENES02].[CVE_ALM] 
");


$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

 

?>
<body>
<?php include_once "navbar.php";?>
<div class="container-fluid">

<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
	<h1 style="display:inline-block; font-size:22px;">MULTIALMACEN</h1 ><h3  style="display:inline-block; font-size:18px;margin-left:1%;">  NUEVO SAE</h3>
		<!-- <a href="./excel_reporte.php" style="" class="btn small green z-depth-2" target="_blank" >Descargar Reporte Productos</a>
		<br> -->
		<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>ALMACEN</th>
                        <th>DESCR. ALMACEN</th>
                        <th>REFERENCIA</th>
                        <th>DESCRIPCIÓN</th>
						<th>EXIST</th>
						<th>PENDIENTES X RECIBIR</th>
						
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($productos as $producto){ ?>
						<tr>
							<td><?php echo $producto->CVE_ALM ?></td>
                            <td><?php echo $producto->DESCR ?></td>
                            <td><?php echo $producto->CVE_ART ?></td>
                            <td><?php echo $producto->NOMBRE_PRODUCTO; ?></td>
							<td><?php echo $producto->EXIST; ?></td>
							<td> <?php echo  $producto->COMP_X_REC;?></td>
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

  // Or with jQuery

      
		</script>
	</body>

</html>