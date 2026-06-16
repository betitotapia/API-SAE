<?php
include_once "header.php";
include_once "conexion.php";

$sentencia = $base_de_datos->query("SELECT * FROM   [SAE800EMPRESA02].[dbo].[ALMACENES02] ORDER BY [SAE800EMPRESA02].[dbo].[ALMACENES02].CVE_ALM ASC");
$almacenes= $sentencia->fetchAll(PDO::FETCH_OBJ);
?>
<body>
<?php include_once "navbar.php";?>
<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
		<h1>Lista de Almacenes</h1>
		<a href="./excel_almacen_todos.php" class="btn small green z-depth-2" target="_blank" >Descargar Reporte Excel</a>
		<br>
		<div class="table-responsive">
			<table class="table table-dark table-striped" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>Numero de Almacén</th>
                        <th>Almacén</th>
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($almacenes as $almacen){ ?>
						<tr>
                            
                            <td><?php echo $almacen->CVE_ALM ?></td>
							<td><?php echo $almacen->DESCR ?></td>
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