<?php
require_once "includes/auth.php";
require_admin();
header("Content-Type: application/xls; charset=iso-8859-1");
header("Content-Disposition: attachment; filename=clientes_sae.xls");
include_once"conexion.php";
$sentencia = $base_de_datos->query("SELECT * FROM   [SAE800EMPRESA02].[dbo].[CLIE02]");
$clientes= $sentencia->fetchAll(PDO::FETCH_OBJ);
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>

<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
		<h1>CATALOGO DE CLIENTES</h1>
		<!--<a href="./excel_reporte.php" style="" class="btn small green z-depth-2" target="_blank" >Descargar Reporte Productos</a>-->
		<br>
		<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>CLAVE</th>
                        <th>STATUS</th>
                        <th>NOMBRE</th>
                        <th>NOMBRE COMERCIAL</th>
                        <th>RFC</th>
                        <th>CALLE</th>
                        <th>NO. INT</th>
                        <th>NO. EXT</th>
                        <th>COLONIA</th> 
                        <th>C.P.</th>
                        <th>POBLACION</th>                       
                        <th>MUNICIPIO</th>
                        <th>ESTADO</th>
                        <th>TEL</th>
                        <th>MAIL</th>
                        <tH>USO DE CFDI</tH>
                        <th>METODO DE PAGO</th>
                        <th>FORMA DE PAGO</th>
                        <th>REGIMEN F</th>

						
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($clientes as $cliente){ ?>
						<tr>

							<td><?php echo $cliente->CLAVE ?></td>
                            <td ><?php if($cliente->STATUS=="A"){
                                echo "ACTIVO";
                                }else{
                                echo "INACTIVO";    
                            }                           
                            ?></td>
                            <td><?php echo $cliente->NOMBRE ?></td>
                            <td><?php echo $cliente->NOMBRECOMERCIAL ?></td>
                            <td><?php echo $cliente->RFC?></td>
                            <td><?php echo $cliente->CALLE ?></td>
                            <td><?php echo $cliente->NUMINT ?></td>
                            <td><?php echo $cliente->NUMEXT ?></td>
                            <td><?php echo $cliente->COLONIA ?></td>
                            <td><?php echo $cliente->CODIGO ?></td>
                            <td><?php echo $cliente->LOCALIDAD ?></td>
                            <td><?php echo $cliente->MUNICIPIO ?></td>
                            <td><?php echo $cliente->ESTADO ?></td>
                            <td><?php echo $cliente->TELEFONO?></td>
                            <td><?php echo $cliente->EMAILPRED ?></td>
                            <td><?php echo $cliente->USO_CFDI ?></td>
                            <td><?php echo $cliente->METODODEPAGO ?></td>
                            <td><?php echo $cliente->FORMADEPAGOSAT?></td>
                            <td><?php echo $cliente->REG_FISC ?></td>
                            
							

							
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

	</body>

</html>
