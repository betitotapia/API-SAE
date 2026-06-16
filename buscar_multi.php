<?php
set_time_limit(1500);
include_once "conexion.php";

$CVE_ALM = $_POST['cve_alm'];
if ($CVE_ALM ==200){
	$sentencia = $base_de_datos->query("SELECT M.CVE_ART, M.CVE_ALM, M.EXIST,M.STOCK_MIN, M.STOCK_MAX, I.CVE_ART,I.DESCR, A.CVE_ALM, A.DESCR AS ALMA
FROM MULT02 M
INNER JOIN INVE02 I ON I.CVE_ART=M.CVE_ART
INNER JOIN ALMACENES02 A ON A.CVE_ALM = M.CVE_ALM
WHERE M.STATUS ='A' ");
}
else{
$sentencia = $base_de_datos->query("SELECT M.CVE_ART, M.CVE_ALM, M.EXIST,M.STOCK_MIN, M.STOCK_MAX, I.CVE_ART,I.DESCR, A.CVE_ALM, A.DESCR AS ALMA
FROM MULT02 M
INNER JOIN INVE02 I ON I.CVE_ART=M.CVE_ART
INNER JOIN ALMACENES02 A ON A.CVE_ALM = M.CVE_ALM
WHERE M.STATUS ='A' AND M.CVE_ALM=$CVE_ALM");
}

$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

?>
	<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>CVE_ART</th>
                        <th>DESCRIPCIÓN</th>
					    <th>ALMACEN</th>
                        <th>EXIST</th>
                        <th>STOCK MINIMO</th>
                        <th>STOCK MAXIMO</th>
						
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
                            <td><?php echo $producto->CVE_ALM."-".$producto->ALMA ?></td>
							<td><?php echo $producto->EXIST ?></td>
                            <td><?php echo $producto->STOCK_MIN ?></td>
                            <td><?php echo $producto->STOCK_MAX ?></td>
											
							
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