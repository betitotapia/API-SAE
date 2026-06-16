<div id="modal_multi" class="modal"  style="width:80%; height: fit-content;">
    <div class="modal-content">
      <h4>Multialmacen</h4>
      <p>Alta en multialmacen</p>
      <form class="col s12" id="form-busqueda">
					  <div class="row card-panel">
                      <div class="input-field col s6">
						  <input type="text" class="input-field col6 s6" id="sku" name="sku" placeholder="CLAVE ARTICULO/SKU" >
                      </div>
                      <div class="input-field col s6" >
                        <input type="number" class="input-field col6 s6" id="almacen" name="almacen" placeholder="" >
                      </div>
						<button type="button" id="btn-buscar" class="btn btn-default" onclick="guardar_multi()"><span class='glyphicon glyphicon-search'></span>GUARDAR</button>
					  </div>
					</form>
      <div id="loader" style="position: absolute;	text-align: center;	top: 55px;	width: 100%;display:none;"></div><!-- Carga gif animado -->
					<div class="outer_div" ></div><!-- Datos ajax Final -->
    </div>
    
  
  </div>