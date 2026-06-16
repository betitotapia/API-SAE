<?php
/*
CRUD con SQL Server y PHP
@author parzibyte [parzibyte.me/blog]
@date 2019-06-03
================================
Este archivo lista todos los
datos de la tabla, obteniendo a
los mismos como un arreglo
================================
*/
?>
<?php
include_once "conexion.php";
$sentencia = $base_de_datos->query("select * from dbo.INVE01, dbo.CVES_ALTER01 where dbo.INVE01.CVE_ART = dbo.CVES_ALTER01.CVE_ART");
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

?>
<!--Recordemos que podemos intercambiar HTML y PHP como queramos-->

<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
		<h1>Listar con arreglo</h1>
		<a href="" target="_blank">PRUEBAS</a>
		<br>
		<div class="table-responsive">
			<table class="table table-bordered">
				<thead class="thead-dark">
					<tr>
						<th>SKU</th>
                        <th>Referencia</th>
						<th>Descripcion</th>
						<th>Unidad</th>
						<th>Editar</th>
						<th>Eliminar</th>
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
							
                            <td><?php echo $producto->CVE_ALTER ?></td>
                            <td><?php echo $producto->DESCR ?></td>
							<td><?php echo $producto->UNI_MED ?></td>
							<td><a class="btn btn-warning" href="<?php echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>
							<td><a class="btn btn-danger" href="<?php echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>