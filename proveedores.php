<?php
require_once "includes/auth.php";
require_admin();
include_once "header.php";
include_once "conexion.php";
$sentencia = $base_de_datos->query("SELECT * FROM   [SAE800EMPRESA02].[dbo].[PROV02] ORDER BY [SAE800EMPRESA02].[dbo].[PROV02].CLAVE ASC");
$proveedores= $sentencia->fetchAll(PDO::FETCH_OBJ);


?>
<body>
<?php include_once "navbar.php";?>
<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-12">
		<h1>Lista de proveedores</h1>
		<a href="./excel_proveedores.php" class="btn small green z-depth-2" target="_blank" >Descargar Lista</a>
		<br>
		<div class="table-responsive">
			<table class="table table-primary table-striped" id="myTable">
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
<script>
		var tabla = document.querySelector("#myTable");
		var dataTable = new DataTable(tabla);
	</script>
	</body>

</html>
