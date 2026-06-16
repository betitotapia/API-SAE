
<!DOCTYPE html>
<html lang="">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>SUMED</title>

		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/css/materialize.min.css">
		<link href="https://cdn.jsdelivr.net/npm/vanilla-datatables@latest/dist/vanilla-dataTables.min.css" rel="stylesheet" type="text/css">
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<script src="https://cdn.jsdelivr.net/npm/vanilla-datatables@latest/dist/vanilla-dataTables.min.js" type="text/javascript"></script> 
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" charset="utf-8"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/js/materialize.min.js"></script>
      
		<script>
  $(".sidenav-trigger").sideNav();</script> 
	</head>
<?php
include_once "conexion.php";
$sentencia = $base_de_datos->query("SELECT CVE_ART, DESCR, TIPO_ELE, EXIST, STATUS FROM  [SAE800EMPRESA02].[dbo].[INVE02] ");
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);
?>
<body>
	
<nav>
    <div class="nav-wrapper">
      <a href="index.php" class="brand-logo">SUMED-SAE_2</a>
      <a href="#" data-activates="slide-out" class="button-collapse"><i class="material-icons">menu</i></a>
      <ul class="right hide-on-med-and-down">
        <li><a href="index.php">Inicio</a></li>
        <li><a href="back_order.php">Back-Order</a></li>
        <li><a href="recepciones.php">Recepciones</a></li>
        <li><a href="productos2.php">Productos y Servicios</a></li>
        <!-- <li><a href="movimientos_inventario.php">Movimientos Inventario</a></li> -->
        <!-- <li><a href="lotes.php">Lotes</a></li> -->
      <li><a href="multialmacen.php">Multialmacen</a></li>
        <li><a href="clientes.php">Clientes</a></li>
        <li><a href="almacen.php">Almacenes</a></li>
        <li><a href="proveedores.php">Proveedores</a></li>
      </ul>
    </div>
  </nav>

  <ul class="side-nav" id="slide-out">
        <li><a href="index.php">INICIO</a></li>
        <li><a href="back_order.php">Back-Order</a></li>
        <li><a href="recepciones.php">Recepciones</a></li>
        <li><a href="productos2.php">Productos y Servicios</a></li>
        <!-- <li><a href="movimientos_inventario.php">Movimientos Inventario</a></li> -->
        <!-- <li><a href="lotes.php">Lotes</a></li> -->
        <li><a href="multialmacen.php">Multialmacen</a></li>
        <li><a href="clientes.php">Clientes</a></li>
        <li><a href="almacenes.php">Almacenes</a></li>
        <li><a href="proveedores.php">Proveedores</a></li>
      </ul>

<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
 <!--empieza modal-->
<?php
include "modal/modal_consulta_lotes.php";
?>
<!--TERMINA MODAL-->
	<div class="col-12">
		<h1>CATALOGO DE PRODUCTOS</h1>
		<a href="./excel_reporte.php" style="" class="btn small green z-depth-2" target="_blank" >Descargar Reporte Productos</a>
		<br>
		<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                       
                        <th>REFERENCIA</th>
                        <th>DESCRIPCIÓN</th>
						<th>EXIST</th>
						<th>PENDIENTES X RECIBIR</th>
						<th>ORDEN DE COMPRA</th>
						<th>PROVEEDOR</th>
						
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($productos as $producto){ ?>
						<tr>

							<td><?php echo $producto->CVE_ART ?></td>
                            <td><?php echo $producto->DESCR ?></td>
							<td><?php
							echo $producto->EXIST;
							?>
							</td>
							<td>
							<?php
								$sql_cve = "SELECT SUM(PXR) AS TOTAL_PXR FROM [SAE800EMPRESA02].[dbo].[PAR_COMPO02] WHERE CVE_ART = ?";
								$stmt = $base_de_datos->prepare($sql_cve);
								$stmt->execute([$producto->CVE_ART]);
								$pendientes = $stmt->fetchAll(PDO::FETCH_OBJ);

								foreach ($pendientes as $pendiente){
									echo $pendiente->TOTAL_PXR;
									
								}?>

							</td>
							<td>
							<?php
								$sql_oc="SELECT CVE_DOC, CVE_ART, PXR FROM [SAE800EMPRESA02].[dbo].[PAR_COMPO02] WHERE CVE_ART= '".$producto->CVE_ART."' AND PXR != 0";
								$result_oc = $base_de_datos->query($sql_oc);
								$compras= $result_oc->fetchAll(PDO::FETCH_OBJ);
								foreach ($compras as $compra){
									echo $compra->CVE_DOC." <br>";
								}?>
							</td>

						    <td><?php 
                            $sku=$producto->CVE_ART;
                            $sentencia = $base_de_datos->query("SELECT * FROM [SAE800EMPRESA02].[dbo].[PRVPROD02], [SAE800EMPRESA02].[dbo].[PROV02] WHERE [SAE800EMPRESA02].[dbo].[PRVPROD02].CVE_PROV = [SAE800EMPRESA02].[dbo].[PROV02].CLAVE AND [SAE800EMPRESA02].[dbo].[PRVPROD02].CVE_ART='".$sku."'");
                            $claves= $sentencia->fetchAll(PDO::FETCH_OBJ);
							foreach($claves as $clave){
								echo $clave->NOMBRE;
							}
                            ?></td>
							<td>
							</div> 
                        	<button data-target="modal_lotes" class="btn modal-trigger" onclick="load('<?php echo $producto->CVE_ART; ?>')">Ver Lotes</button>
                            
			            </div>
						
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
</div>
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script>
	$(".button-collapse").sideNav();
	$('.modal').modal({
    dismissible: true, // Modal can be dismissed by clicking outside of the modal
    opacity: 0.5, // Opacity of modal background
    inDuration: 300, // Transition in duration
    outDuration: 200, // Transition out duration
    startingTop: '2%', // Starting top style for modal
    endingTop: '10%', // Ending top style for modal
  });
	
		var tabla = document.querySelector("#myTable");
		var dataTable = new DataTable(tabla);


	function load(id){
			console.log('Loading');
			$("#loader").fadeIn('slow');
			$.ajax({
				url:'./ajax/buscar_lotes_detalle.php?action=ajax&id='+id,
				 beforeSend: function(objeto){
				 $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
			  },
				success:function(data){
					$(".outer_div").html(data).fadeIn('slow');
					$('#loader').html('');
					
				}
			})
		}



	</script>
	</body>

</html>