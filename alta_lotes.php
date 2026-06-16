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
    <body>
<div class="">
      <h4>Alta de Lotes</h4>
      <div id="resultados"></div>
      <form class="col s12" id="busqueda" >
      <div class="row card-panel" id="">
            <div class="input-field col s12">
                     <input type="number"  id="almacen" name="almacen"  placeholder="Almacen" require>
            </div>
            <div class="input-field col s6"> 
                <label for="sku">Clave Artículo</label>    
                                  
               <input type="text" class=""name="sku" id="sku" placeholder="Clave Artículo o referencia"  maxlength="10" >
              
            </div>
            <div class="input-field col s6 "> 
            <button type="button" id="btn-buscar" class="btn btn-default" onclick="revision_sku()"><span class='glyphicon glyphicon-search'></span>VERIFICAR SKU</button>       
            </div>
            <div class="input-field col s12"> 
            <label for="cantidad">Cantidad</label>              
            <input type="number" class="" name="cantidad" id="cantidad" placeholder="Cantidad"  >
            </div>
            <div class="input-field col s6">
            <label for="lote">Lote</label>
            <input type="text" class="" name="lote" id="lote" placeholder="Lote"    maxlength="12">
            </div>
            <div class="input-field col s6 "> 
            <button type="button" id="btn-lote" class="btn btn-default" onclick="revision_lote()"><span class='glyphicon glyphicon-search'></span>VERIFICAR LOTE</button>       
            </div>
            <div class="input-field col s12">
                <label for="caducidad"></label>
                    <input type="date" class="" name="caducidad" id="caducidad" placeholder="Caducidad"  >
            </div>
                                
                    <button type="buttom" id="btn-buscar" class="btn btn-default" onclick="guardar_lote()"><span class='glyphicon glyphicon-search'></span> Guardar</button>
      </div>
            </form>		
					
    </div>
</div>
<script>

    function revision_sku(){
      
       if(document.getElementById("sku").value == '' && document.getElementById("almacen").value == ''){
         Materialize.toast('Debe ingresar la clave del artículo o referencia', 4000);
       }else{
         var sku=document.getElementById("sku").value;
         var almacen=document.getElementById("almacen").value;
         event.preventDefault();
        $.ajax({
        type: "GET",
        url: "ajax/verificar_sku.php",
        data: "sku="+sku+"&almacen="+almacen,
		 beforeSend: function(objeto){
			$("#resultados").html("Mensaje: Cargando...");
		  },
        success: function(datos){
		$("#resultados").html(datos);
		}
			});
       }

       
  }
  function revision_lote(){
      
      if(document.getElementById("sku").value == '' && document.getElementById("almacen").value == ''){
        Materialize.toast('Debe ingresar la clave del artículo o referencia', 4000);
      }else{
        var sku=document.getElementById("sku").value;
        var almacen=document.getElementById("almacen").value;
        var lote=document.getElementById("lote").value;
        event.preventDefault();
       $.ajax({
       type: "GET",
       url: "ajax/verificar_lote.php",
       data: "sku="+sku+"&almacen="+almacen+"&lote="+lote,
        beforeSend: function(objeto){
           $("#resultados").html("Mensaje: Cargando...");
         },
       success: function(datos){
       $("#resultados").html(datos);
       }
           });
      }

      
 }

 function guardar_lote(){
    event.preventDefault();
 
	if(document.getElementById("sku").value == '' && document.getElementById("almacen").value == '' && document.getElementById("lote").value == '' && document.getElementById("caducidad").value == '' && document.getElementById("cantidad").value == ''){ 
       alert("Debes ingresar todos los campos");
        
    } else{
        var almacen=document.getElementById("almacen").value;
         var sku=document.getElementById("sku").value;
         var cantidad=document.getElementById("cantidad").value;
         var lote=document.getElementById("lote").value;
         var caducidad=document.getElementById("caducidad").value;
         $.ajax({
       type: "GET",
       url: "ajax/guardar_lote.php",
       data: 'almacen='+almacen+'&sku='+sku+'&cantidad='+cantidad+'&lote='+lote+'&caducidad='+caducidad,
        beforeSend: function(objeto){
           $("#resultados").html("Mensaje: Cargando...");
         },
       success: function(datos){
       $("#resultados").html(datos);
       }
           });
         
           }

}


</script>
</body>
</html>