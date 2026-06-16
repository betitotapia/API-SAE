<?php
session_start();
$id_user=session_id();
include_once "../conexion.php";


$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
if($action == 'ajax'){
    // escaping, additionally removing everything that could be (html/javascript-) code
   // $q = strip_tags($_REQUEST['q'], ENT_QUOTES);
    $q = htmlspecialchars(strip_tags($_REQUEST['q']), ENT_QUOTES);
   
   
    if(isset($_GET['id'])){
       $id_producto = $_GET['id'];
    }
    
   include 'pagination.php'; //include pagination file
  
   $reload = './productos2.php';
    
    //  var_dump($sentencia->queryString);
    //  $sentencia = $base_de_datos->query("SELECT [SAE800EMPRESA01].[dbo].[MULT01].[CVE_ART],[SAE800EMPRESA01].[dbo].[MULT01].[CVE_ALM], [SAE800EMPRESA01].[dbo].[MULT01].[EXIST],[SAE800EMPRESA01].[dbo].[MULT01].[COMP_X_REC],
    // [SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ART],[SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ALTER] FROM [SAE800EMPRESA01].[dbo].[MULT01], [SAE800EMPRESA01].[dbo].[CVES_ALTER01]
    // WHERE [SAE800EMPRESA01].[dbo].[MULT01].[CVE_ART]= [SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ART] AND [SAE800EMPRESA01].[dbo].[MULT01].[CVE_ALM]=1 
    // AND [SAE800EMPRESA01].[dbo].[MULT01].[CVE_ART]='".$q."' OR [SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ALTER] ='".$q."' ORDER BY [SAE800EMPRESA01].[dbo].[MULT01].[CVE_ART] OFFSET $offset ROWS FETCH NEXT $per_page ROWS ONLY");  
    
        $sentencia=$base_de_datos->query("SELECT CVE_ART, LOTE, CVE_ALM, FCHCADUC, CANTIDAD FROM LTPD02 ORDER BY  CVE_ALM DESC");
         $sentencia->execute();
         $productos= $sentencia->fetchAll(PDO::FETCH_OBJ);
?>
<div class="tabe-responsive">

<table class="display" id="myTable">
				<thead class="thead-dark">
					<tr>
                        <th>REFERENCIA</th>
                        <th>ALMACEN</th>
                        <th>LOTE</th>
                        <th>CADUCIDAD</th>
                        <th>EXISTENCIA</th>
						<th>CANTIDAD</th>
						
					</tr>
				</thead>

<tbody>
					<!--
					Atención aquí, sólo esto cambiará
					Pd: no ignores las llaves de inicio y cierre {}
					-->
					<?php 
                    if (empty($productos)) {
                        echo "No hay resultados.";
                    }
                    else{
                    foreach($productos as $producto){ ?>
						<tr>

							<td><?php 
                            echo $producto->CVE_ART ?>
                          	
                        </td>
                            <td ><?php echo $producto->CVE_ALTER ?>
                            <input type="hidden" id="referencia_<?php echo $producto->LOTE?>" value="<?php echo $producto->CVE_ALTER?>"  >
                            <input type="hidden" id="destino_<?php echo $producto->LOTE?>" value="<?php echo $destino?>"  >
                        </td>
                            <td><?php echo $producto->CVE_ALM ?>
                        </td>
                         <td><?php echo $producto->LOTE?></td>

                        <td><?php echo date_format(date_create($producto->FCHCADUC), 'd/m/Y')?>
                         </td> 
						<td><?php echo $producto->CANTIDAD?>
                                <input type="hidden" id="existencia_<?php echo $producto->LOTE?>" value="<?php echo $producto->CANTIDAD?>"  >
						</td>
                        
						 
							<!-- <td><a class="btn btn-warning" href="<?php //echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>
					<td><a class="btn btn-danger" href="<?php //echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td> -->
                    
						</tr>
					<?php } ?>
                    <tr>
					<td colspan=5><span class="pull-right">
					<?php
					 //echo paginate($reload, $page, $total_pages, $adjacents);
					?></span></td>
				</tr>
				</tbody>
                
			</table>
</div>
<?php

}
}

?>