<?php
set_time_limit(1500);
include_once "../conexion.php";

$CVE_ALM = $_POST['cve_alm'];
echo "<script>console.log('clave de almacen ".$CVE_ALM."')</script>";
  
   
        $sentencia=$base_de_datos->query("SELECT CVE_ART, CVE_ALM, LOTE, FCHCADUC, CANTIDAD, REG_LTPD
        FROM LTPD02 
        WHERE CVE_ALM = ".$CVE_ALM." ORDER BY CVE_ART ASC ");
        $sentencia->execute();
        $productos= $sentencia->fetchAll(PDO::FETCH_OBJ);
        //var_dump($sentencia);
?>
<div class="tabe-responsive">

<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>REFERENCIA</th>
                        <th>ALMACEN</th>
                        <th>LOTE</th>
                        <th>CADUCIDAD</th>
						<th>CANTIDAD</th>
						
					</tr>
				</thead>
                <tbody>
			<?php
                    foreach($productos as $producto){ ?>
						<tr>

						<td><?php echo $producto->CVE_ART ?>
                        <td><?php echo $producto->CVE_ALM ?></td>
                        <td><?php echo $producto->LOTE?></td>
                        <td><?php echo date_format(date_create($producto->FCHCADUC), 'd/m/Y')?></td>
						<td><?php echo $producto->CANTIDAD?></td>
						
						</tr>
					<?php } ?>
                    
				</tbody>
                
			</table>
            <script>
		var tabla = document.querySelector("#myTable");
		var dataTable = new DataTable(tabla);
	</script>