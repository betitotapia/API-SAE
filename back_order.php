<?php
ini_set('memory_limit', '2400M');
set_time_limit(1500);

require_once "includes/api.php";
$api = new SAEApi();
$ordenes =$api->backOrders();
include_once "includes/header.php";

?>
<body>
<?php include_once "includes/navbar.php";?>
<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
		<h1 style="font-size:28px;">Reporte de Back Orders</h1>
		<a href="reportes/excel_backorder.php" style="" class="btn small green z-depth-2" target="_blank" >Descargar Reporte Excel</a>
		<br>
		<div class="table-responsive">
			<table class="display responsive-card-table" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>FECHA ENTREGA</th>
                        <th>DOCUMENTO</th>
					    <th>REFER_PROVEEDOR</th>
						<th>REFERENCIA</th>
						<th>DESCRIPCION</th>
                        <th>ORDENADAS</th>
                        <th>PENDIENTES</th>
						<th>UNIDAD</th>
						<th>OBSERVACIONES</th>
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($ordenes['data'] as $row){
                        $pendientes = (float)($row['PENDIENTES'] ?? $row['PXR'] ?? 0);
                        if ($pendientes <= 0) {
                            continue;
                        }
                    ?>
						<tr data-card-title="<?php echo htmlspecialchars($row['CVE_DOC'] ?? '') ?>" data-card-subtitle="<?php echo htmlspecialchars($row['CVE_ART'] ?? '') ?>">
                            <td data-label="Fecha entrega"><?php 
                            $date_doc=date_create($row['FECHA_DOC']);
                            echo date_format($date_doc,"d/m/Y"); ?></td>
                            <td class="mobile-card-hide" data-label="Documento"><?php echo $row['CVE_DOC'] ?></td>
							<td data-label="Refer. proveedor"><?php echo $row['SU_REFER'] ?></td>
                           	<td class="mobile-card-hide" data-label="Referencia"><?php echo $row['CVE_ART'] ?></td>
                            <td data-label="Descripcion"><?php echo $row['DESCR'] ?></td>
                            <td data-label="Ordenadas"><?php echo $row['CANT'] ?></td>
                            <td data-label="Pendientes"><?php echo $pendientes ?></td>
							<td data-label="Unidad"><?php echo $row['UNI_MED'] ?></td>
							<td data-label="Observaciones"><?php echo $row['OBSERVACIONES'] ?></td>
							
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
