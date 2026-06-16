<div id="modal_lotes" class="modal"  style="width:80%; height: fit-content;">
    <div class="modal-content">
      <h4>Editar Lote</h4>
      <p>Cambiar existencias</p>
      <form class="col s12" id="form-busqueda">
					  <div class="row card-panel">
                      <div class="input-field col s6">
						  <input type="text" class="input-field col6 s6" id="sku_lote" name="sku_lote" placeholder="CLAVE ARTICULO/SKU" >
                      </div>
                      <div class="input-field col s6" >
                        <input type="number" class="input-field col6 s6" id="almacen_lote" name="almacen_lote" placeholder="almacen" >
                      </div>
                      <div class="input-field col s6" >
                        <input type="text" class="input-field col6 s6" id="lote" name="lote" placeholder="lote" >
                      </div>
                      <div class="input-field col s6" >
                        <input type="number" class="input-field col6 s6" id="cantidad_lote" name="cantidad_lote" placeholder="cantidad" >
                      </div>
						<button type="button" id="btn-buscar" class="btn btn-default" onclick="editar_lote()"><span class='glyphicon glyphicon-search'></span>GUARDAR</button>
					  </div>
					</form>
      <div id="loader" style="position: absolute;	text-align: center;	top: 55px;	width: 100%;display:none;"></div><!-- Carga gif animado -->
					<div class="outer_div" ></div><!-- Datos ajax Final -->
    </div>
    
  
  </div>