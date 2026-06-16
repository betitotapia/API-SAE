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
session_start();
$id_user=session_id();
include_once "conexion.php";
?>

<style>
	.btn-pdf{
		background-color: #cb1031;
	}
	.btn-search{
		background-color: #723175;
	}
</style>



<body>
<nav>
    <div class="nav-wrapper">
      <a href="index.php" class="brand-logo">SUMED-SAE_2</a>
      <a href="#" data-activates="slide-out" class="button-collapse"><i class="material-icons">menu</i></a>
      <ul class="right hide-on-med-and-down">
      <li> <a href="index.php">Inicio</a></li>
        <li><a href="back_order.php">Back-Order</a></li>
        <li><a href="recepciones.php">Recepciones</a></li>
        <li><a href="productos2.php">Productos y Servicios</a></li>
        <!-- <li><a href="lotes.php">Lotes</a></li>
        <li><a href="multialmacen.php">Multialmacen</a></li> -->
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
        <!-- <li><a href="lotes.php">Lotes</a></li>
        <li><a href="multialmacen.php">Multialmacen</a></li> -->
        <li><a href="clientes.php">Clientes</a></li>
        <li><a href="almacenes.php">Almacenes</a></li>
        <li><a href="proveedores.php">Proveedores</a></li>
      </ul>
      
  
<div class="section container">

	<div class="col-row">
		<h4>CONCILIAR INVENTARIO</h4>
  <!-- <p><?php echo $id_user; ?></p> -->
		
		<br>
                
             </div>
                <button data-target="" class="btn btn-search" onclick="load()" >CONCILIAR INVENTARIO</button>
			       </div>
      
			<div class="outer-div" >
			</div>		
		</div>
	</div>
<!--empieza modal-->
<?php
?>
<!--TERMINA MODAL-->
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script>

function load(){

	alert('Si continua se realizara la conciliacion de lotes con multialmacen y multialmacen con el inventario general');
			
			$("#loader").fadeIn('slow');
			$.ajax({
				url:'./ajax/conciliar_inve.php',
                beforeSend: function(objeto){
				 $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
			  },
				success:function(datos){
					$(".outer_div").html(datos);
					alert('El inventario se actualizo correctamente');
				}
			})
		}

	</script>
	</body>

</html>