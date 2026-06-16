
		

<?php
include_once "header.php";
include_once "conexion.php";

?>

<body>
<div class="container-fluid">
<div class="panel panel-info info-tab">
		<div class="panel-heading">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col-row">
		<h1>PRODUCTOS</h1>
		
		<br>
		<form id="busqueda">
			<div class="form-row" id="esconder">
					<label for="" class="col-md-2 control-label">REFERENCIA</label>
					<div class="col-md-2">
						<input type="text"  id='referencia' name='referencia'>
					
					</div>
					<label for="" class="col-md-2 control-label">DESCRIPCION</label>
					<div class="col-md-2">
						<input type="text"  id='descripcion' name='descripcion'>
					
					</div>

                    <label for="" class="col-md-2 control-label">PROVEEDOR</label>
                    <select class='form-control col-md-2'  id="proveedor" name="proveedor">
							<option selected value="">Selecciona un proveedor</option>
								<?php $consulta=$base_de_datos->query("SELECT * FROM PROV01");
									$provedores= $consulta->fetchAll(PDO::FETCH_OBJ);
									foreach ($provedores as $provedor){
								?>
							<option value="<?php echo $provedor->CLAVE;?>"><?php echo $provedor->CLAVE."--".$provedor->NOMBRE;?></option>
							<?php
								}
							?>				
						</select>
					</div>
				
				
					<div  class="btn-toolbar" role="toolbar">
					<div class="btn-group">
						<button class="btn btn-info" type="submit" >Buscar</button>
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
             url: "ajax/comparar_referencias.php",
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
var almacen=document.getElementById('almacen').value;
var tipo_dato=document.getElementById('tipo_dato').value;
var valor_buscado=document.getElementById('valor_buscado').value;
location.href="reportes.php?almacen="+ almacen + "&tipo_dato="+tipo_dato + "&valor_buscado=" + valor_buscado;
           
}
function descargar_excel() {
var almacen=document.getElementById('almacen').value;
var tipo_dato=document.getElementById('tipo_dato').value;
var valor_buscado=document.getElementById('valor_buscado').value;
location.href="excel_almacen.php?almacen="+ almacen + "&tipo_dato="+tipo_dato + "&valor_buscado=" + valor_buscado;
           
}
	

$(document).ready(function(){
	
		var tabla = document.querySelector("#myTable");
		var dataTable = new DataTable(tabla);
		
});

	</script>
	</body>

</html>