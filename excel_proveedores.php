<?php
require_once "includes/auth.php";
require_admin();
header("Content-Type: application/xls; charset=iso-8859-1");
header("Content-Disposition: attachment; filename=proveedores.xls");
include_once"conexion.php";
$sentencia = $base_de_datos->query("SELECT * FROM [SAE800EMPRESA01].[dbo].[ALMACENES01] ORDER BY [SAE800EMPRESA01].[dbo].[ALMACENES01].CVE_ALM ASC");
$proveedores= $sentencia->fetchAll(PDO::FETCH_OBJ);

 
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
		<link href="https://cdn.jsdelivr.net/npm/vanilla-datatables@latest/dist/vanilla-dataTables.min.css" rel="stylesheet" type="text/css">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/vanilla-datatables@latest/dist/vanilla-dataTables.min.js" type="text/javascript"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" charset="utf-8"></script>
		
		<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.3/html5shiv.js"></script>
			<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
	</head>
<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
		<h1>Lista de proveedores</h1>
		
        <br>
		<div class="table-responsive">
			<table class="table table-dark table-striped" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>CODIGO DE PROVEESOR</th>
                        <th>PROVEEDOR</th>
                        <th>RFC</th>
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($proveedores as $proveedor){ ?>
						<tr>
                            <?php
                        $pre="SM";
                        if($proveedor->CLAVE<=9){
                            $sub="00";
                        }elseif($proveedor->CLAVE>=10 && $proveedor->CLAVE<=99 ){
                            $sub="0";
                        }else{
                            $sub="";
                        }
                            ?>
                            <td><?php echo $pre.$sub.trim($proveedor->CLAVE," ") ?></td>
							<td><?php echo $proveedor->NOMBRE ?></td>
                            <td><?php echo $proveedor->RFC ?></td>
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
