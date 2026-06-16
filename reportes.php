
<?php
date_default_timezone_set("America/Mexico_City");
ob_start();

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
<!DOCTYPE html>
<html lang="">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>SUMED</title>

		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
		<link rel="stylesheet" href="./css/style.css"  type="text/css">
		<link href="https://cdn.jsdelivr.net/npm/vanilla-datatables@latest/dist/vanilla-dataTables.min.css" rel="stylesheet" type="text/css">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/vanilla-datatables@latest/dist/vanilla-dataTables.min.js" type="text/javascript"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" charset="utf-8"></script>
		
	
		<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
		<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.3/html5shiv.js"></script>
			<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
	</head>
    <body>
		<div class="header"></div>
		<div>
        <h1 style="font-size:20px;">Reporte de existencias de Almacén: <?php echo $almacen ?></h1>
        <h2 style="font-size:15px;">BUSQUEDA POR: <?php echo $encabezado ?><?php echo ($_GET['valor_buscado'])?></h2>
		<p>Fecha de reporte: <?php echo $fecha_actual; ?></p>
		</div>
<table class="table" id="myTable">
<thead class="table-dark">
					<tr>
                        <th>SKU</th>
                        <th>REFERENCIA</th>
                        <th>DESCRIPCION</th>
                        <th>EXISTENCIAS</th>
						<th>FECHA CADUCIDAD</th>
						<th>ALMACEN</th>
						<th>LOTE</th>
                        <th>CANT*LOTE</th>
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
							<td><?php echo $producto->EXISTENCIAS_TOTALES ?></td>
							<td><?php 
                            $date_doc=date_create($producto->FECHA_CADUCACION);
                            echo date_format($date_doc,"d/m/Y"); ?></td>
                            <td><?php echo $producto->ALMACEN ?></td>
							<td><?php echo $producto->LOTE ?></td>
                            <td><?php echo $producto->CANTIDAD_POR_LOTE?></td>
							<!--<td><a class="btn btn-warning" href="<?php //echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>-->
							<!--<td><a class="btn btn-danger" href="<?php //echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td>-->
						</tr>
					<?php } ?>
				</tbody>
				</table>
                <script>
		
	</script>
	</body>

</html>
<?php
$html=ob_get_clean();
require_once 'libreria/dompdf/autoload.inc.php';
use Dompdf\Dompdf;
$dompdf = new Dompdf();
$options =$dompdf->getOptions();
$options->set(array('isRemoteEnabled'=> true));
$dompdf->setOptions($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('letter');
//$dompdf->setPaper('A4', 'Landscape');
$dompdf->render();
$dompdf->stream("reporte.pdf",array("Attachment"=>false));
exit;

?>