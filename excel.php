<?php
header("Content-Type: application/xls; charset=iso-8859-1");
header("Content-Disposition: attachment; filename=back_orders.xls");
include_once "conexion.php";
$sentencia = $base_de_datos->query("SELECT 
COMPRA.FECHA_DOC,COMPRA.CVE_DOC,COMPRA.SU_REFER,COMPRA.STATUS,COMPRA.CVE_OBS AS OBSERVACIONES,
PAR_COMPRA.CVE_DOC, PAR_COMPRA.CVE_ART, PAR_COMPRA.PXR, PAR_COMPRA.CANT,INVE02.CVE_ART, INVE02.DESCR,INVE02.EXIST,INVE02.UNI_MED
FROM [SAE800EMPRESA02].[dbo].[COMPO02] AS COMPRA 
INNER JOIN [SAE800EMPRESA02].[dbo].[PAR_COMPO02] AS PAR_COMPRA ON COMPRA.CVE_DOC=PAR_COMPRA.CVE_DOC
INNER JOIN [SAE800EMPRESA02].[dbo].[INVE02] AS INVE02 ON PAR_COMPRA.CVE_ART=INVE02.CVE_ART
WHERE PAR_COMPRA.PXR > 0 
AND COMPRA.STATUS ='E' AND COMPRA.SU_REFER LIKE 'REQ%' ORDER BY COMPRA.FECHA_DOC DESC");
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

 
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>

<table class="display" id="myTable">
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
					<?php foreach($productos as $producto){ ?>
						<tr>
                            <td><?php 
                            $date_doc=date_create($producto->FECHA_DOC);
                            echo date_format($date_doc,"d/m/Y"); ?></td>
                            <td><?php echo $producto->CVE_DOC ?></td>
							<td><?php echo $producto->SU_REFER ?></td>
                           	<td><?php echo $producto->CVE_ART ?></td>
                            <td><?php echo $producto->DESCR ?></td>
                            <td><?php echo $producto->CANT ?></td>
                            <td><?php echo $producto->PXR ?></td>
							<td><?php echo $producto->UNI_MED ?></td>
							<td><?php
							$objeto=$producto->OBSERVACIONES;
								if($objeto=="" || $objeto==0){
									echo'SIN OBSERVACIONES';
								}else{
							$sentencia2 = $base_de_datos->query("SELECT * FROM [SAE800EMPRESA02].[dbo].[OBS_DOCC02] WHERE [SAE800EMPRESA02].[dbo].[OBS_DOCC02].CVE_OBS='".$objeto."'");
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
            