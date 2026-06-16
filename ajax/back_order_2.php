<?php
include_once "../conexion.php";
$action = (isset($_REQUEST['action'])&& $_REQUEST['action'] !=NULL)?$_REQUEST['action']:'';
	if($action == 'ajax'){
		// escaping, additionally removing everything that could be (html/javascript-) code
         $q = mysqli_real_escape_string($base_de_datos,(strip_tags($_REQUEST['q'], ENT_QUOTES)));
		
		$fColumns = array('[SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE.ART]','[SAE800EMPRESA01].[dbo].[INVE01].[DESCR]');//Columnas de busqueda
		$sTable = "[SAE800EMPRESA01].[dbo].[COMPO01], [SAE800EMPRESA01].[dbo].[PAR_COMPO01], [SAE800EMPRESA01].[dbo].[CVES_ALTER01], [SAE800EMPRESA01].[dbo].[INVE01]";
		 $sWhere = "";
		 $sWhere.=" WHERE  [SAE800EMPRESA01].[dbo].[COMPO01].[CVE_DOC] = [SAE800EMPRESA01].[dbo].[PAR_COMPO01].[CVE_DOC] AND [SAE800EMPRESA01].[dbo].[PAR_COMPO01].[CVE_ART]= [SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ART] AND [SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ART]=[SAE800EMPRESA01].[dbo].[INVE01].[CVE_ART] AND [SAE800EMPRESA01].[dbo].[PAR_COMPO01].[PXR] > 0";
		if ( $_GET['q'] != ""  )
		{
			$sWhere = "WHERE (";
			for ( $i=0 ; $i<count($fColumns) ; $i++ )
			{
				$sWhere .= $fColumns[$i]." LIKE '%".$q."%' OR ";
			}
			$sWhere = substr_replace( $sWhere, "", -3 );
			$sWhere .= ')';
		}            
		
		$sWhere.=" ORDER BY [SAE800EMPRESA01].[dbo].[COMPO01].[FECHA_DOC] ASC";

		include 'pagination.php'; //include pagination file
		//pagination variables
		$page = (isset($_REQUEST['page']) && !empty($_REQUEST['page']))?$_REQUEST['page']:1;
		$per_page = 10; //how much records you want to show
		$adjacents  = 4; //gap between pages after number of adjacents
		$offset = ($page - 1) * $per_page;
		//Count the total number of row in your table*/
		$count_query   = mysqli_query($con, "SELECT count(*) AS numrows FROM $sTable  $sWhere ");
		$row= mysqli_fetch_array($count_query);
		$numrows = $row['numrows'];
		$total_pages = ceil($numrows/$per_page);
		$reload = './index.php';
		//main query to fetch the data
		//$sql="SELECT * FROM  $sTable $sWhere LIMIT $offset,$per_page";
		
		$base_de_datos->query("SELECT $sTable $sWhere LIMIT $offset,$per_page");
		$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);
		//echo "<script>console.log('no admin');</script>";
		}
	
			?>
			<div class="table-responsive">
			<table class="table table-bordered">
				<thead class="thead-dark">
					<tr>
                        <th>FECHA ENTREGA</th>
                        <th>DOCUMENTO</th>
                        <th>SKU</th>
						<th>REFERENCIA</th>
						<th>DESCRIPCION</th>
                        <th>ORDENADAS</th>
                        <th>PENDIENTES</th>
						<th>UNIDAD</th>
					</tr>
				</thead>
				<tbody>
					
					<?php foreach($productos as $producto){ ?>
						<tr>
                            <td><?php 
                            $date_doc=date_create($producto->FECHA_DOC);
                            echo date_format($date_doc,"d/m/Y"); ?></td>
                            <td><?php echo $producto->CVE_DOC ?></td>
							<td><?php echo $producto->CVE_ART ?></td>
                            <td style="font-weight: 600;"><?php echo $producto->CVE_ALTER ?></td>
                            <td><?php echo $producto->DESCR ?></td>
                            <td><?php echo $producto->CANT ?></td>
                            <td><?php echo $producto->PXR ?></td>
							<td><?php echo $producto->UNI_MED ?></td>
							<!--<td><a class="btn btn-warning" href="<?php echo "editar.php?id=" . $producto->id?>">Editar 📝</a></td>-->
							<!--<td><a class="btn btn-danger" href="<?php echo "eliminar.php?id=" . $producto->id?>">Eliminar 🗑️</a></td>-->
						</tr>
					<?php } ?>
				</tbody>
					<td colspan=7><span class="pagination pull-right"><?php
					 echo paginate($reload, $page, $total_pages, $adjacents);
					?></span></td>
				</tr>
			  </table>
			</div>
			<?php
		
	
?>