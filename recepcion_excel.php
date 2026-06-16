<?php
date_default_timezone_set("America/Mexico_City");
header("Content-Type: application/xls; charset=iso-8859-1");
header("Content-Disposition: attachment; filename=reporte_recepciones.xls");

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
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
		<div class="table-responsive">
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