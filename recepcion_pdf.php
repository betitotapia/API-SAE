
<?php
date_default_timezone_set("America/Mexico_City");
ob_start();

include_once "conexion.php";


$f_inicio = $_GET['f_inicio'];
$f_final = $_GET['f_final'];

$fe_inicio_inicio=date_create($f_inicio);
$fecha_inicio=date_format($fe_inicio_inicio,'Ymd H:i:s');
$fe_final=date_create($f_final);
$fecha_final=date_format($fe_final,'Ymd H:i:s');

echo "<script>console.log('".$fecha_inicio."')</script>";

$sentencia = $base_de_datos->query("SELECT 
REC.FECHA_DOC,REC.CVE_DOC,REC.SU_REFER,REC.STATUS,REC.CVE_OBS AS OBSERVACIONES, REC.NUM_ALMA, REC.CVE_CLPV,REC.SERIE, REC.FOLIO, 
REC.SU_REFER, PAR_REC.CVE_DOC, PAR_REC.CVE_ART, PAR_REC.PXR, PAR_REC.CANT, ALTERNA.*,INVE01.* FROM
[SAE800EMPRESA01].[dbo].[COMPR01] AS REC, [SAE800EMPRESA01].[dbo].[PAR_COMPR01] AS PAR_REC, 
[SAE800EMPRESA01].[dbo].[CVES_ALTER01] AS ALTERNA, [SAE800EMPRESA01].[dbo].[INVE01] AS INVE01
WHERE  REC.CVE_DOC = PAR_REC.CVE_DOC AND PAR_REC.CVE_ART= ALTERNA.CVE_ART AND
ALTERNA.CVE_ART=INVE01.CVE_ART AND REC.STATUS ='E' AND REC.FECHA_DOC BETWEEN '$fecha_inicio' AND '$fecha_final'  ORDER BY REC.FECHA_DOC DESC");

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
        <h1 style="font-size:20px;">Reporte de existencias de Recepciones de <?php echo $f_inicio?> a <?php echo $f_final?></h1>
		
		</div>
		<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>FECHA DE RECEPCION</th>
                        <th>DOCUMENTO</th>
					    <th>REFERENCIA PROVEEDOR</th>
                        <th>PROVEDOR</th>
                        <th>SKU</th>
						<th>REFERENCIA</th>
						<th>DESCRIPCION</th>
                        <th>RECIBIDAS</th>
                        <th>ALMACEN</th>
						<th>OBSERVACIONES</th>
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($productos as $producto){ ?>
						<tr>
                            <td><?php 
                            $date_doc=date_create($producto->FECHA_DOC);
                            echo date_format($date_doc,"d/m/Y"); ?></td>
                            <td><?php echo $producto->CVE_DOC ?></td>
							<td><?php echo $producto->SU_REFER ?></td>
                            <td><?php 
                            $sku=$producto->CVE_ART;
                             $sentencia = $base_de_datos->query("SELECT * FROM [SAE800EMPRESA01].[dbo].[PRVPROD01], [SAE800EMPRESA01].[dbo].[PROV01] WHERE [SAE800EMPRESA01].[dbo].[PRVPROD01].CVE_PROV = [SAE800EMPRESA01].[dbo].[PROV01].CLAVE AND [SAE800EMPRESA01].[dbo].[PRVPROD01].CVE_ART='".$sku."'");
                            $claves= $sentencia->fetchAll(PDO::FETCH_OBJ);
							foreach($claves as $clave){
								echo $clave->NOMBRE;
							}
                            ?></td>
							<td><?php echo $producto->CVE_ART ?></td>
                            <td style="font-weight: 600;"><?php echo $producto->CVE_ALTER ?></td>
                            <td><?php echo $producto->DESCR ?></td>
                            <td><?php echo $producto->CANT ?></td>
							<td><?php echo $producto->NUM_ALMA ?></td>
							<td><?php
							$objeto=$producto->OBSERVACIONES;
								if($objeto=="" || $objeto==0){
									echo'SIN OBSERVACIONES';
								}else{
							$sentencia2 = $base_de_datos->query("SELECT * FROM [SAE800EMPRESA01].[dbo].[OBS_DOCC01] WHERE [SAE800EMPRESA01].[dbo].[OBS_DOCC01].CVE_OBS='".$objeto."'");
							$obss= $sentencia2->fetchAll(PDO::FETCH_OBJ);
							foreach($obss as $obs );
								echo $obs->STR_OBS;
								}
						   ?></td>
							
							<!--<td><a class="btn btn-warning" href="<?php //echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>-->
							<!--<td><a class="btn btn-danger" href="<?php //echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td>-->
						</tr>
					<?php } ?>
				</tbody>
			</table>
            
			       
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
$dompdf->setPaper('legal','Landscape');
//$dompdf->setPaper('A4', 'Landscape');
$dompdf->render();
$dompdf->stream("reporte.pdf",array("Attachment"=>false));
exit;

?>