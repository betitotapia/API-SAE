
		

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
					<label for="" class="col-md-2 control-label">Almacenes</label>
					<div class="col-md-2">
						<select class='form-control input-sm-1'  id="almacen" name="almacen">
							<option selected value="">Selecciona un almacén</option>
								<?php $consulta=$base_de_datos->query("SELECT * FROM ALMACENES01");
									$almacenes= $consulta->fetchAll(PDO::FETCH_OBJ);
									foreach ($almacenes as $almacen){
								?>
							<option value="<?php echo $almacen->CVE_ALM;?>"><?php echo $almacen->CVE_ALM."--".$almacen->DESCR;?></option>
							<?php
								}
							?>				
						</select>
						
					<label for="" class="col-md-6 control-label">Valor de Busqueda</label>
					<div class="col-md-6">
						<select class='form-control input-sm-1'  name="tipo_dato" id="tipo_dato">
							<option selected value="1">REFERENCIA</option>
							<option value="2">DESCRIPCION</option>
							<option value="3">LOTE</option>						
						</select>
					</div>
					<div>
						<input type="text" name="valor_buscado" id="valor_buscado" placeholder="ingresa el valor de referencia, lote o descripción ">
					</div>
				
					<div  class="btn-toolbar" role="toolbar">
					<div class="btn-group">
						<button class="btn btn-info" type="submit" >Buscar</button>
						<button id="descarga" onclick="descargar()" class="btn btn-success" style="display:inline;">PDF</button>
						<button id="descarga_excel" onclick="descargar_excel()" class="btn btn-danger" style="display:inline;">Excel</button>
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
             url: "buscar_almacen.php",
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