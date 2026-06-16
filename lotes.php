<?php
ini_set('memory_limit', '2400M');
include_once "header.php";
include_once "conexion.php";
$sentencia = $base_de_datos->query("SELECT INVE01.CVE_ART, INVE01.DESCR, LTPD01.CVE_ART,LTPD01.LOTE,LTPD01.CVE_ALM,LTPD01.CANTIDAD, LTPD01.STATUS, LTPD01.FCHULTMOV,  LTPD01.FCHCADUC, CVES_ALTER01.CVE_ART, CVES_ALTER01.CVE_ALTER  FROM INVE01, LTPD01, CVES_ALTER01 WHERE INVE01.CVE_ART=LTPD01.CVE_ART AND CVES_ALTER01.CVE_ART=INVE01.CVE_ART AND LTPD01.STATUS='A' ORDER BY CVE_ALM ASC ");
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);
?>
<body>
<?php include_once "navbar.php";?>
<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
		<h1>CATALOGO DE LOTES</h1>
		<!--<a href="./excel_reporte.php" style="" class="btn small green z-depth-2" target="_blank" >Descargar Reporte Productos</a>-->
		<br>
		<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>SKU</th>
                        <th>REFERENCIA</th>
                        <th>DESCRIPCIÓN</th>
						<th>LOTE</th>
                        <th>CADUCIDAD</th>
						<th>EXISTENCIAS</th>
						<th>ALMACEN</th>
						<th>FECHA ULTIMO MOV</th>
						
						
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
                            <td style="font-weight: 600;"><?php echo $producto->CVE_ALTER ?></td>
                            <td><?php echo $producto->DESCR ?></td>
							<td><?php echo $producto->LOTE ?></td>
                            <?php 
                            $caducidad=date_create($producto->FCHCADUC);
                            $caducidad2=date_format($caducidad,"d-m-Y");
                            $fecha_actual=date("d-m-Y");
							$fecha_actual4=date("d-m-Y",strtotime($fecha_actual."+3 month"));
                            $fecha_actual2=date("d-m-Y",strtotime($fecha_actual."+6 month"));
                            $fecha_actual3=date("d-m-Y",strtotime($fecha_actual."+1 year"));
                            $date1=strtotime($caducidad2);
                            $date2=strtotime($fecha_actual2);
                            $date3=strtotime($fecha_actual3);
							$date4=strtotime($fecha_actual4);
							$fecha_ult_mov=$producto->FCHULTMOV;
                            if($date1>=$date3){
                              $style= "style='background-color:green;'"  ;
                            }else if($date1>=$date2 & $date1<$date3) {
                                $style= "style='background-color:orange;'" ; 
                            }else if($date1>=$date4 & $date1<$date2) {
                                $style= "style='background-color:yellow;'" ; 
							}else {
                                $style= "style='background-color:red;'" ; 
                            }
                            ?>
							<td <?php echo $style;?>><?php echo $caducidad2;?></td>
                            <td><?php echo $producto->CANTIDAD ?>
							<td>
							<?php 
                            $sku1=$producto->CVE_ART;
							$clave_alm=$producto->CVE_ALM;
                            $sentencia2 = $base_de_datos->query("SELECT ALMACENES01.CVE_ALM, ALMACENES01.DESCR FROM [SAE800EMPRESA01].[dbo].[ALMACENES01] WHERE  [SAE800EMPRESA01].[dbo].[ALMACENES01].CVE_ALM='".$clave_alm."'");
                            $almacenes= $sentencia2->fetchAll(PDO::FETCH_OBJ);
							foreach($almacenes as $almacen){
								echo $almacen->CVE_ALM." ".$almacen->DESCR;
							}
                            ?>

							</td>
							</td>
							<td>
							<?php echo $fecha_ult_mov;?>
							</td>

						    <td><?php 
                            $sku=$producto->CVE_ART;
                            $sentencia = $base_de_datos->query("SELECT PRVPROD01.CVE_ART, PRVPROD01.CVE_PROV, PROV01.CLAVE, PROV01.NOMBRE FROM [SAE800EMPRESA01].[dbo].[PRVPROD01], [SAE800EMPRESA01].[dbo].[PROV01] WHERE [SAE800EMPRESA01].[dbo].[PRVPROD01].CVE_PROV = [SAE800EMPRESA01].[dbo].[PROV01].CLAVE AND [SAE800EMPRESA01].[dbo].[PRVPROD01].CVE_ART='".$sku."'");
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