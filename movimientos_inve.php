<!-- <?php
ini_set('memory_limit', '2400M');
include_once "header.php";
include_once "conexion.php";
$sentencia = $base_de_datos->query("SELECT TOP 1000 MINVE01.REFER, MINVE01.CVE_ART,MINVE01.TIPO_DOC,MINVE01.NUM_MOV,MINVE01.CVE_CPTO,MINVE01.FECHAELAB,
MINVE01.ALMACEN,MINVE01.CANT,MINVE01.COSTO,MINVE01.CVE_FOLIO, INVE01.CVE_ART,INVE01.DESCR FROM  MINVE01, INVE01  
WHERE  MINVE01.CVE_ART=INVE01.CVE_ART AND TIPO_DOC='M' ORDER BY MINVE01.NUM_MOV DESC");
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);
?>
<body>
<?php include_once "navbar.php";?>
<div class="container-fluid">
<div class="row">
<!-- Aquí pon las col-x necesarias, comienza tu contenido, etcétera -->
	<div class="col s12">
		<h2>Movimientos al inventario</h2>
		<a href="traspasos.php"  class=" btn small green z-depth-2" target="_blank" ><i class="material-icons">repeat</i>Nuevo traspaso</a>
		<!-- <a href="alta_lotes.php"  class=" btn small blue z-depth-2"  ><i class="material-icons">add</i>Alta de lotes</a> -->
		<button data-target="modal_lotes" class="btn yellow modal-trigger" >Editar Lote</button>
		<button data-target="modal_multi" class="btn modal-trigger" onclick="verificar()">Alta en multialmacen</button>

	<div id="resultados" class="outer_div">


	</div>
		<div class="table-responsive">
			<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>Documento</th>
                        <th>Clave articulo</th>
                        <th>Descripción</th>
                        <th>Concepto</th>
                        <th>Almacén</th>
                        <th>Fecha</th>
						<th>Cantidad</th>
						<th>Costo</th>
						<th>Acción</th>
						
					</tr>
				</thead>
				<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php foreach($productos as $producto){ ?>
						<tr>
                            <td><?php echo $producto->REFER ?></td>
							<td><?php echo $producto->CVE_ART ?></td>
                            <td><?php echo $producto->DESCR ?></td>
                            <td><?php echo $producto->CVE_CPTO;?></td>
                            <td><?php echo $producto->ALMACEN;?></td>
                            <td><?php 
                             $elaboracion=date_create($producto->FECHAELAB);
                             $elaboracion2=date_format($elaboracion,"d-m-Y");
                            echo $elaboracion2;?></td>
                            <td><?php echo $producto->CANT;?></td>
                            <td>$<?php echo number_format($producto->COSTO,2,".",",");?></td>
                          <td><a class="btn btn-warning" href="<?php echo "ajax/traspaso_reimpresion2.php?CVE_FOLIO_SALIDA=".$producto->CVE_FOLIO."&REFER=".$producto->REFER ?>"> <i class="material-icons">print</i></i></a></td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
</div>
<?php 
	  include 'modal/modal_multi.php';
	  include 'modal/modal_lotes.php';
?>
<script>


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

		function guardar_multi(){
			var sku=$("#sku").val();
			var almacen = $("#almacen").val();
			$.ajax({
				url:'./ajax/agregar_multi.php?sku='+sku+'&almacen='+almacen,
				 beforeSend: function(objeto){
				 $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
			  },
				success:function(data){
					$(".outer_div").html(data).fadeIn('slow');
					$('#loader').html('');
					
				}
			})
		}

		function guardar_lote(){
			var sku=$("#sku_lote").val();
			var almacen = $("#almacen_lote").val();
			var lote= $("#lote").val();
			var cantidad= $("#cantidad_lote").val();
			$.ajax({
				url:'./ajax/agregar_multi.php?sku='+sku+'&almacen='+almacen,
				 beforeSend: function(objeto){
				 $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
			  },
				success:function(data){
					$(".outer_div").html(data).fadeIn('slow');
					$('#loader').html('');
					
				}
			})
		}


		function editar_lote(){
			var sku=$("#sku_lote").val();
			var almacen = $("#almacen_lote").val();
			var lote= $("#lote").val();
			var cantidad= $("#cantidad_lote").val();
			$.ajax({
				url:'./ajax/actualizar_lote.php?sku='+sku+'&almacen='+almacen+'&lote='+lote+'&cantidad='+cantidad,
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

</html> -->