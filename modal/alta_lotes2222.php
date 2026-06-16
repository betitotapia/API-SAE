<div id="modal2" class="modal"  style="width:80%; height: fit-content;">
    <div class="modal-content">
      <h4>Alta de Lotes</h4>
      <p></p>
      <form class="col s6" id="form-busqueda">
     
      <div class="input-field col s6">
            
                  <input type="text" class="validate" id="almacen" name="almacen"  maxlength="20" placeholder="Almacen">
                                                   
			            <input type="text" class=""name="sku" id="sku" placeholder="Clave Artículo o referencia" >
                  <a class="btn-floating btn-small waves-effect waves-light red" onclick ="" ><i class="material-icons">add</i></a>
			            <input type="number" class="" name="cantidad" id="cantidad" placeholder="Cantidad"  >

                  <input type="text" class="" name="lote" id="lote" placeholder="Lote"  >
                
                        <input type="date" class="" name="caducidad" id="caducidad" placeholder="Caducidad"  >
						
			<button type="button" id="btn-buscar" class="btn btn-default" onclick="load(1)"><span class='glyphicon glyphicon-search'></span> Buscar</button>
					
					</form>
      <div id="loader" style="position: absolute;	text-align: center;	top: 55px;	width: 100%;display:none;"></div><!-- Carga gif animado -->
					<div class="outer_div" ></div><!-- Datos ajax Final -->
     </div>
    
  
  </div>