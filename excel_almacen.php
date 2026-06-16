<?php
date_default_timezone_set("America/Mexico_City");
header("Content-Type: application/xls; charset=iso-8859-1");
header("Content-Disposition: attachment; filename=reporte_lotes_almacen.xls");

include_once "conexion.php";

$fecha_actual = date("d-m-Y h:i:s");
$almacen=intval(($_GET['almacen']));

if(($_GET['tipo_dato'])==1){

	$referencia =  strtoupper(($_GET['valor_buscado']));
	$sentencia = $base_de_datos->query("SELECT INVE01.CVE_ART AS SKU, CVES_ALTER01.CVE_ALTER AS REFERENCIA, INVE01.DESCR AS DESCRIPCION, INVE01.EXIST AS EXISTENCIAS_TOTALES, LTPD01.LOTE,LTPD01.FCHCADUC AS FECHA_CADUCACION, ALMACENES01.DESCR AS ALMACEN, LTPD01.CANTIDAD AS CANTIDAD_POR_LOTE FROM LTPD01, INVE01, ALMACENES01, CVES_ALTER01 WHERE INVE01.CVE_ART = LTPD01.CVE_ART AND CVES_ALTER01.CVE_ART = INVE01.CVE_ART AND LTPD01.CVE_ALM = $almacen AND CVES_ALTER01.CVE_ALTER = '$referencia' AND LTPD01.CVE_ALM = ALMACENES01.CVE_ALM AND LTPD01.CANTIDAD>0 ORDER BY LTPD01.CANTIDAD DESC");
	$encabezado="Referencia: ";
}
elseif(($_GET['tipo_dato'])==2){
	$descripcion = strtoupper(($_GET['valor_buscado']));
	$sentencia = $base_de_datos->query("SELECT INVE01.CVE_ART AS SKU, CVES_ALTER01.CVE_ALTER AS REFERENCIA, INVE01.DESCR AS DESCRIPCION, INVE01.EXIST AS EXISTENCIAS_TOTALES, LTPD01.LOTE,LTPD01.FCHCADUC AS FECHA_CADUCACION, ALMACENES01.DESCR AS ALMACEN, LTPD01.CANTIDAD AS CANTIDAD_POR_LOTE FROM LTPD01, INVE01, ALMACENES01, CVES_ALTER01 WHERE INVE01.CVE_ART = LTPD01.CVE_ART AND CVES_ALTER01.CVE_ART = INVE01.CVE_ART AND LTPD01.CVE_ALM = $almacen AND LTPD01.CVE_ALM = ALMACENES01.CVE_ALM AND INVE01.DESCR LIKE '%$descripcion%' ORDER BY INVE01.DESCR ASC");
	$encabezado="Descripción;: ";
}
elseif(($_GET['tipo_dato'])==3){
	$lote = strtoupper(($_GET['valor_buscado']));
	$sentencia = $base_de_datos->query("SELECT INVE01.CVE_ART AS SKU, CVES_ALTER01.CVE_ALTER AS REFERENCIA, INVE01.DESCR AS DESCRIPCION, INVE01.EXIST AS EXISTENCIAS_TOTALES,  LTPD01.LOTE, LTPD01.FCHCADUC AS FECHA_CADUCACION, ALMACENES01.DESCR AS ALMACEN, LTPD01.CANTIDAD AS CANTIDAD_POR_LOTE FROM LTPD01, INVE01, ALMACENES01, CVES_ALTER01 WHERE LTPD01.CVE_ALM = $almacen AND INVE01.CVE_ART = LTPD01.CVE_ART AND CVES_ALTER01.CVE_ART = INVE01.CVE_ART AND  ALMACENES01.CVE_ALM=$almacen AND LTPD01.CVE_ALM = $almacen AND LTPD01.LOTE = '$lote' ORDER BY LTPD01.CANTIDAD DESC" );
	$encabezado="Lote: ";
}
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<div class="header"></div>
		<div>
        <h1 style="font-size:20px;">Reporte de existencias de Almacén: <?php echo $almacen ?></h1>
        <h2 style="font-size:15px;">BUSQUEDA POR: <?php echo $encabezado ?><?php echo ($_GET['valor_buscado'])?></h2>
		<p>Fecha de reporte: <?php echo $fecha_actual; ?></p>
		</div>
<div id="tabla"class="table-responsive">
			<table class="display" id="myTable">
<thead class="thead-dark">
<tr>
                        <th>SKU</th>
                        <th>REFERENCIA</th>
                        <th>DESCRIPCION</th>
						<th>LOTE</th>
						<th>FECHA CADUCIDAD</th>
						<th>CANT*LOTE</th>
						<th>ALMACEN</th>
						
                        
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
							<td><?php echo $producto->DESCRIPCION?></td>
							<td><?php echo $producto->LOTE ?></td>
							<td><?php 
                            $date_doc=date_create($producto->FECHA_CADUCACION);
                            echo date_format($date_doc,"d/m/Y"); ?></td>
							<td><?php echo $producto->CANTIDAD_POR_LOTE?></td>
                            <td><?php echo $producto->ALMACEN ?></td>
							
                            
							<!--<td><a class="btn btn-warning" href="<?php //echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>-->
							<!--<td><a class="btn btn-danger" href="<?php //echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td>-->
						</tr>
					<?php } ?>
				</tbody>
				</table>
                </body>
</html>