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
      <a href="index.php" class="brand-logo">SUMED-SAE</a>
      <a href="#" data-activates="slide-out" class="button-collapse"><i class="material-icons">menu</i></a>
      <ul class="right hide-on-med-and-down">
      <li> <a href="index.php">Inicio</a></li>
        <li><a href="back_order.php">Back-Order</a></li>
        <li><a href="recepciones.php">Recepciones</a></li>
        <li><a href="productos2.php">Productos y Servicios</a></li>
        <li><a href="lotes.php">Lotes</a></li>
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
        <li><a href="lotes.php">Lotes</a></li>
        <li><a href="multialmacen.php">Multialmacen</a></li>
        <li><a href="clientes.php">Clientes</a></li>
        <li><a href="almacenes.php">Almacenes</a></li>
        <li><a href="proveedores.php">Proveedores</a></li>
      </ul>
      
  
<div class="section container">

	<div class="col-row">
		<h4>TRASPASOS</h4>
  <p><?php echo $id_user; ?></p>
		
		<br>
		<form id="busqueda" class="col s12">

			<div class="row card-panel" id="">

                         <div class="input-field col s6">
                                <input type="date"  id="fecha" name="fecha"  >
                                
                        </div> 

                        <div class="input-field col s6">
                        <label for="documento" class="col s6">Documento</label>
                                <input type="text" class="validate" id="documento" name="documento"  maxlength="20">
                                
                        </div> 
				
                    <div class="input-field col s6">
                  
                            <select id="origen" name="origen"  >
                               <option value="" selected>Selecciona Origen</option>     
                            </select>
                            <label for="origen" class="col s6">ALMACEN DE ORIGEN</label>
                    </div>
                    <div class="input-field col s6">
                        <label for="salida" class="col s6">SALIDA</label>
                                <input type="text" style="text-align: center;" id="salida" name="salida" value="58" readonly>
                                
                        </div> 
                        <div class="input-field col s6">
                        
                                <select id="destino" name="destino" >
                                <option value="" selected>Selecciona Destino</option>
                                </select>
                                <label for="destino" class="col s6">ALMACEN DE DESTINO</label>
                        </div>

                        <div class="input-field col s6">
                        <label for="entrada" class="col s6">ENTRADA</label>
                                <input type="text" style="text-align: center;" id="entrada" value="7"  name="entrada" readonly>
                                
                        </div> 
                        <button data-target="modal1" class="btn modal-trigger" onclick="verificar()">Agregar Productos</button>
                                <button class="btn btn-info btn-search col s2" type="submit" >Guardar traspaso</button>
			            </div>
			</form>	
      <div id="eliminar">

      </div>
			<div id="resultados">
			</div>		
		</div>
	</div>
<!--empieza modal-->
<?php
include "modal/modal_productos.php";
?>
<!--TERMINA MODAL-->
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script>

    function verificar(){

      if($("#origen").val() == "" || $("#destino").val() == ""){
      alert("Debes seleccionar un almacen de origen y de destino");
       
      }else{
  // the "href" attribute of .modal-trigger must specify the modal ID that wants to be triggered
  $('.modal').modal({
    dismissible: true, // Modal can be dismissed by clicking outside of the modal
    opacity: 0.5, // Opacity of modal background
    inDuration: 300, // Transition in duration
    outDuration: 200, // Transition out duration
    startingTop: '2%', // Starting top style for modal
    endingTop: '10%', // Ending top style for modal
  });
      }
    }


		function load(page){
			var q= $("#q").val();
      var origen= $("#origen").val();
      var destino= $("#destino").val();
			$("#loader").fadeIn('slow');
			$.ajax({
				url:'./ajax/agregar_productos_traspaso.php?action=ajax&page='+page+'&q='+q+'&origen='+origen+'&destino='+destino,
				 beforeSend: function(objeto){
				 $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
			  },
				success:function(data){
					$(".outer_div").html(data).fadeIn('slow');
					$('#loader').html('');
					
				}
			})
		}
$(".button-collapse").sideNav();

        $(document).ready(function(){
            $.ajax({
                url: 'ajax/traspasos_select.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    let select = $('#origen');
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
 
        $(document).ready(function(){
            $.ajax({
                url: 'ajax/traspasos_select.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    let select = $('#destino');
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

function descargar() {
var f_inicio=document.getElementById('f_inicio').value;
var f_final=document.getElementById('f_final').value;

location.href="recepcion_pdf.php?f_inicio="+ f_inicio + "&f_final="+f_final ;
           
}
function descargar_excel() {

var f_inicio=document.getElementById('f_inicio').value;
var f_final=document.getElementById('f_final').value;
location.href="recepcion_excel.php?f_inicio="+ f_inicio + "&f_final="+f_final ;
           
}
$(document).ready(function() {
    $('select').material_select();
  });

function agregar(lote){

  if ( document.getElementById("cantidad_"+lote).value==""){
    
    alert("Debes introducir una cantidad mayor a 0");
  
		}else{
  var sku=document.getElementById("sku_"+lote).value;
  var cantidad=document.getElementById("cantidad_"+lote).value;
  var existencia=document.getElementById("existencia_"+lote).value;
  var caducidad=document.getElementById("caducidad_"+lote).value;
  var referencia=document.getElementById("referencia_"+lote).value;
  var almacen=document.getElementById("almacen_"+lote).value;
  var reg_ltpd=document.getElementById("reg_ltpd_"+lote).value;
  var destino=document.getElementById("destino_"+lote).value;
  console.log(caducidad);

      $.ajax({
        type: "POST",
        url: "ajax/mostrar_productos_traspaso.php",
        data: "sku="+sku+"&lote="+lote+"&cantidad="+cantidad+"&existencia="+existencia+"&lote="+lote+"&caducidad="+caducidad+"&referencia="+referencia+"&almacen="+almacen+"&reg_ltpd="+reg_ltpd+"&destino="+destino,
		 beforeSend: function(objeto){
			$("#resultados").html("Mensaje: Cargando...");
		  },
        success: function(datos){
		$("#resultados").html(datos);
		}
			});
  }
}
function VentanaCentrada(theURL) { //v3.
  
  window.open(theURL);
}

$("#busqueda").submit(function(){
		 
		  var fecha_traspaso = $("#fecha").val();
      var documento = $("#documento").val();
		  var origen = $("#origen").val();
		  var destino = $("#destino").val();
		  var entrada = $("#entrada").val();
		  var salida = $("#salida").val();
		  
      if (documento==""||fecha_traspaso==""||origen==""||destino==""){
			  alert("Debes rellenar todos los datos");
			  return false;
		  }
		 VentanaCentrada('ajax/guardar_traspaso.php?fecha='+fecha_traspaso+'&documento='+documento+'&origen='+origen+'&destino='+destino+'&entrada='+entrada+'&salida='+salida);
     	});
		


		
  function eliminar(id,lote){
  console.log('estamos dentro de eliminar'+id+' '+lote);
    $.ajax({
        type: "GET",
        url: "ajax/mostrar_productos_traspaso.php",
        data: "id="+id+"&lote="+lote,
        beforeSend: function(objeto){
			$("#resultados").html("Mensaje: Cargando...");
		  },
        success: function(datos){
		$("#resultados").html(datos);
		}
			});

		}

    document.addEventListener('DOMContentLoaded', function () {
        // Seleccionar el formulario y el botón
        const formulario = document.getElementById('form-busqueda');
        const botonBuscar = document.getElementById('btn-buscar');

        // Interceptar el evento "keydown" en el formulario
        formulario.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault(); // Cancela la acción por defecto (enviar formulario)
                botonBuscar.click(); // Simula el clic en el botón "Buscar"
            }
        });

        // Agregar función al botón de buscar
        // botonBuscar.addEventListener('click', function () {
        //     const valorBusqueda = document.getElementById('campo-busqueda').value;
        //     alert('Buscando: ' + valorBusqueda); // Ejemplo de acción
            // Aquí puedes llamar a tu función de búsqueda o enviar el formulario
        // });
    });

	</script>
	</body>

</html>