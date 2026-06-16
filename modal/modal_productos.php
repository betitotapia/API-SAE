<div id="modal1" class="modal"  style="width:80%; height: fit-content;">
    <div class="modal-content">
      <h4>Productos</h4>
      <p>Selecciona los productos a traspasar</p>
      <form class="col s12" id="form-busqueda">
					  <div class="row card-panel">
						  <input type="text" class="input-field col6 s6" id="q" placeholder="Buscar productos" >
						
						<button type="button" id="btn-buscar" class="btn btn-default" onclick="load(1)"><span class='glyphicon glyphicon-search'></span> Buscar</button>
					  </div>
					</form>
      <div id="loader" style="position: absolute;	text-align: center;	top: 55px;	width: 100%;display:none;"></div><!-- Carga gif animado -->
					<div class="outer_div" ></div><!-- Datos ajax Final -->
    </div>
    
  
  </div>