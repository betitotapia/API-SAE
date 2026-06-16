



<?php
include_once "conexion.php";

$f_inicio = $_POST['f_inicio'];
$f_final = $_POST['f_final'];

$fe_inicio_inicio=date_create($f_inicio);
$fecha_inicio=date_format($fe_inicio_inicio,'Ymd H:i:s');
$fe_final=date_create($f_final);
$fecha_final=date_format($fe_final,'Ymd H:i:s');

echo "<script>console.log('".$fecha_inicio."')</script>";

$sentencia = $base_de_datos->query("SELECT 
REC.FECHA_DOC,REC.CVE_DOC,REC.SU_REFER,REC.STATUS,REC.CVE_OBS AS OBSERVACIONES, REC.NUM_ALMA, REC.CVE_CLPV,REC.SERIE, REC.FOLIO, 
REC.SU_REFER, PAR_REC.CVE_DOC, PAR_REC.CVE_ART, PAR_REC.PXR, PAR_REC.CANT,INVE02.*  FROM
[SAE800EMPRESA02].[dbo].[COMPR02] AS REC
INNER JOIN [SAE800EMPRESA02].[dbo].[PAR_COMPR02] AS PAR_REC ON PAR_REC.CVE_DOC=REC.CVE_DOC
INNER JOIN [SAE800EMPRESA02].[dbo].[INVE02] AS INVE02 ON PAR_REC.CVE_ART = INVE02.CVE_ART
WHERE  REC.STATUS ='E' AND REC.FECHA_DOC BETWEEN '$fecha_inicio' AND '$fecha_final'  ORDER BY REC.FECHA_DOC DESC");

$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

 

?>

		<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>FECHA DE RECEPCION</th>
                        <th>DOCUMENTO</th>
					    <th>REFERENCIA PROVEEDOR</th>
                        <th>PROVEDOR</th>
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
                             $sentencia = $base_de_datos->query("SELECT * FROM [SAE800EMPRESA02].[dbo].[PRVPROD02], [SAE800EMPRESA02].[dbo].[PROV02] 
							 WHERE [SAE800EMPRESA02].[dbo].[PRVPROD02].CVE_PROV = [SAE800EMPRESA02].[dbo].[PROV02].CLAVE 
							 AND [SAE800EMPRESA02].[dbo].[PRVPROD02].CVE_ART='".$sku."'");
                            $claves= $sentencia->fetchAll(PDO::FETCH_OBJ);
							foreach($claves as $clave){
								echo $clave->NOMBRE;
							}
                            ?></td>
							<td><?php echo $producto->CVE_ART ?></td>
                            <td><?php echo $producto->DESCR ?></td>
                            <td><?php echo $producto->CANT ?></td>
							<td><?php echo $producto->NUM_ALMA ?></td>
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
            <script>
		var tabla = document.querySelector("#myTable");
		var dataTable = new DataTable(tabla);
	</script>