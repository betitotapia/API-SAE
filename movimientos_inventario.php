<?php
ini_set('memory_limit', '2400M');
?>
<body>
<?php include_once "navbar.php";?>
<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col s12">
		<h1>Movimientos al inventario</h1>
		<!-- <a href="traspasos.php"  class=" btn small green z-depth-2" target="_blank" ><i class="material-icons">transform</i>Nuevo traspaso</a> -->
		<br>
		<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>Documento</th>
                        <th>Clave articulo</th>
                        <th>Descripción</th>
                        <th>Concepto</th>
                        <th>Almacén</th>
                        <th>Fecha</th>
						<th>Cantidad</th>
						<th>Costo</th>
						<th>Acción</th>
						
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php 
                    include_once "header.php";
                    include_once "conexion.php";
                    $sentencia = $base_de_datos->query("SELECT TOP 5000 MINVE01.REFER, MINVE01.CVE_ART,MINVE01.TIPO_DOC,MINVE01.NUM_MOV,MINVE01.CVE_CPTO,MINVE01.FECHAELAB,
                    MINVE01.ALMACEN,MINVE01.CANT,MINVE01.COSTO,MINVE01.CVE_FOLIO, INVE01.CVE_ART,INVE01.DESCR FROM  MINVE01, INVE01  
                    WHERE  MINVE01.CVE_ART=INVE01.CVE_ART AND TIPO_DOC='M' ORDER BY MINVE01.NUM_MOV DESC");
                    $productos= $sentencia->fetchAll(PDO::FETCH_OBJ);
                    
                    foreach($productos as $producto){ ?>
						<tr>
                            <td><?php echo $producto->REFER ?></td>
							<td><?php echo $producto->CVE_ART ?></td>
                            <td><?php echo $producto->DESCR ?></td>
                            <td><?php echo $producto->CVE_CPTO;?></td>
                            <td><?php echo $producto->ALMACEN;?></td>
                            <td><?php 
                             $elaboracion=date_create($producto->FECHAELAB);
                             $elaboracion2=date_format($elaboracion,"d-m-Y");
                            echo $elaboracion2;?></td>
                            <td><?php echo $producto->CANT;?></td>
                            <td>$<?php echo number_format($producto->COSTO,2,".",",");?></td>
                          <td><a class="btn btn-warning" href="<?php echo "ajax/traspaso_reimpresion.php?CVE_FOLIO_SALIDA=".$producto->CVE_FOLIO."&REFER=".$producto->REFER ?>"> <i class="material-icons">print</i></i></a></td>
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