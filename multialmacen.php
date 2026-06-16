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
		<h4>MULTIALMACEN</h4>
  <!-- <p><?php echo $id_user; ?></p> -->
		
		<br>
		<form id="busqueda" class="col s12">

			<div class="row card-panel" id="">
                  				
            <div class="input-field col s6">
                  
                <select id="cve_alm" name="cve_alm"  >
                      <option value="200" selected>TODOS</option>     
                </select>
      <label for="origen" class="col s6">ALMACEN</label>
             </div>
                <button data-target="modal1" class="btn modal-trigger" >Buscar Multialmacen</button>
			       </div>
			</form>	
      
			<div id="resultados">
			</div>		
		</div>
	</div>
<!--empieza modal-->
<?php
?>
<!--TERMINA MODAL-->
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script>

   function descargar_excel() {

var f_inicio=document.getElementById('f_inicio').value;
var f_final=document.getElementById('f_final').value;
location.href="recepcion_excel.php?f_inicio="+ f_inicio + "&f_final="+f_final ;
        

}

$(document).ready(function(){
            $.ajax({
                url: 'ajax/traspasos_select.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    let select = $('#cve_alm');
                    data.forEach(function(item) {
                        $(document).ready(function(){
                            $('select').material_select();
                        });
                        select.append(`<option value="${item.CVE_ALM}">${item.CVE_ALM}-${item.DESCR}</option>`);
                    });
                },
                error: function(xhr, status, error) {
    console.error("Error al obtener los datos:", xhr.responseText); // Muestra la respuesta del servidor
}
            });
        });


$(document).ready(function() {
    $('select').material_select();
  });


  $( "#busqueda" ).submit(function( event ) {

  var cve_alm=document.getElementById('cve_alm').value;
  if(cve_alm==''){
    alert('Por favor selecciona un almacén');
    return false;
  }else{
    var parametros = $(this).serialize();
     $.ajax({
            type: "POST",
             url: "buscar_multi.php",
            data: parametros,
             beforeSend: function(objeto){
                $("#resultados").html("Mensaje: Cargando...");
              },
            success: function(datos){
            $("#resultados").html(datos);
          }
          
    });
  }
  event.preventDefault();
})



    // document.addEventListener('DOMContentLoaded', function () {
    //     // Seleccionar el formulario y el botón
    //     const formulario = document.getElementById('form-busqueda');
    //     const botonBuscar = document.getElementById('btn-buscar');

    //     // Interceptar el evento "keydown" en el formulario
    //     formulario.addEventListener('keydown', function (e) {
    //         if (e.key === 'Enter') {
    //             e.preventDefault(); // Cancela la acción por defecto (enviar formulario)
    //             botonBuscar.click(); // Simula el clic en el botón "Buscar"
    //         }
    //     });

        // Agregar función al botón de buscar
        // botonBuscar.addEventListener('click', function () {
        //     const valorBusqueda = document.getElementById('campo-busqueda').value;
        //     alert('Buscando: ' + valorBusqueda); // Ejemplo de acción
            // Aquí puedes llamar a tu función de búsqueda o enviar el formulario
        // });
 

	</script>
	</body>

</html>