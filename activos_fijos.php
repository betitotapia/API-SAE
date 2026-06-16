



<?php
include_once "header.php";
include_once "conexion.php";
$sentencia = $base_de_datos->query("SELECT INVE01.CVE_ART AS SKU, CVES_ALTER01.CVE_ALTER AS REFERENCIA, INVE01.DESCR AS DESCRIPCION, INVE01.EXIST AS EXISTENCIAS_TOTALES, ALMACENES01.DESCR AS ALMACEN FROM INVE01, ALMACENES01, CVES_ALTER01 WHERE CVES_ALTER01.CVE_ART = INVE01.CVE_ART  AND  ALMACENES01.CVE_ALM =62 AND INVE01.CVE_ART LIKE '%SM113EM%'");
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

 

?>
<body>

<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
		<h1>Lista de Activos</h1>
		<a href="./excel.php" class="btn small green z-depth-2" target="_blank" >Descargar Reporte Excel</a>
		<br>
		<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>SKU</th>
                        <th>REFERENCIA</th>
                        <th>DESCRIPCION</th>
                        <th>ALMACEN</th>
						<th>EXISTENCIAS</th>
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($productos as $producto){ ?>
						<tr>
                           
                            <td><?php echo $producto->SKU?></td>
                            <td><?php echo $producto->REFERENCIA ?></td>
                            <td><?php echo $producto->DESCRIPCION ?></td>
                            <td><?php echo $producto->ALMACEN ?></td>
                            <td><?php echo $producto->EXISTENCIAS_TOTALES ?></td>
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