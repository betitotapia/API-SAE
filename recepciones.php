

<?php
include_once "header.php";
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
<?php include_once "navbar.php";?>
<div class="container-fluid">
<div class="panel panel-info info-tab">
		<div class="panel-heading">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-row">
		<h1>RECEPCIONES</h1>
		
		<br>
		<form id="busqueda">
			<div class="form-row" id="esconder">
				<label for="" class="col-md-2 control-label">Fecha de Inicio</label>
					<div class="col-md-2">
						<input type="date" id="f_inicio" name="f_inicio">
						</div>
				<label for="" class="col-md-2 control-label">Fecha Final</label>
					<div class="col-md-2">
						<input type="date" id="f_final" name="f_final">
					</div>
					
				
					<div  class="btn-toolbar" role="toolbar">
					<div class="btn-group">
						<button class="btn btn-info btn-search" type="submit" >Buscar</button>
						<button id="descarga" onclick="descargar()" class="btn btn-success btn-pdf" style="display:inline;">PDF</button>
						<button id="descarga_excel" onclick="descargar_excel()" class="btn btn-danger " style="display:inline;">Excel</button>
					</div>
					</div>
			</div>
			</form>	
	</div>
			<div id="resultados">
			</div>		
		</div>
	</div>
 </div>
</div>
<script>
	 	
$( "#busqueda" ).submit(function( event ) {
    var parametros = $(this).serialize();
     $.ajax({
            type: "POST",
             url: "buscar_recepcion.php",
            data: parametros,
             beforeSend: function(objeto){
                $("#resultados").html("Mensaje: Cargando...");
              },
            success: function(datos){
            $("#resultados").html(datos);
			
           
          }
    });
	
  event.preventDefault();
})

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
	



	</script>
	</body>

</html>