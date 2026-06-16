<!DOCTYPE html>
<html lang="es">
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>SUMED</title>

		<!-- Bootstrap CSS -->
         
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/css/materialize.min.css">
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" charset="utf-8"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/js/materialize.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
      
	</head>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        th {
            border-top:2px solid black; 
            border-bottom: 2px solid black;
            font-size: 10px;
        }
        .bfont{
            font-weight: bold;
            font-size: 11px;
        }
        tr{
            margin-top:-6%;
            font-size: 9px;
            line-height: 1px;
        }
    </style>
<?php 
   
    include "../conexion.php";
    // require_once '../vendor/autoload.php';
    // use Spipu\Html2Pdf\Html2Pdf;

    
    if(isset($_GET['CVE_FOLIO_SALIDA'])) {
   
    $CVE_FOLIO_SALIDA=intval($_GET['CVE_FOLIO_SALIDA']);
    $SALIDA=58;
    $ENTRADA=7;

    //echo "<script>alert('estamos dentro del if')</script>";

    $sentencia=$base_de_datos->prepare("SELECT M.ALMACEN, M.CVE_FOLIO, M.CVE_CPTO,M.FECHA_DOCU,M.REFER FROM MINVE01 M WHERE  M.CVE_FOLIO = :CVE_FOLIO_SALIDA AND M.CVE_CPTO=:CVE_CPTO ");
    $sentencia->bindParam(':CVE_FOLIO_SALIDA', $CVE_FOLIO_SALIDA);
    $sentencia->bindParam(':CVE_CPTO', $SALIDA);
    $sentencia->execute();
    $row=$sentencia->fetch(PDO::FETCH_ASSOC);
    $ORIGEN=$row['ALMACEN'];
    $FECHA_ELAB=$row['FECHA_DOCU'];
    $fecha_f=date('d/m/Y', strtotime($FECHA_ELAB));
    $REFERENCIA=$row['REFER'];

    $sentencia=$base_de_datos->prepare("SELECT M.ALMACEN, M.CVE_FOLIO, M.CVE_CPTO FROM MINVE01 M WHERE  M.CVE_FOLIO = :CVE_FOLIO_SALIDA AND M.CVE_CPTO=:CVE_CPTO ");
    $sentencia->bindParam(':CVE_FOLIO_SALIDA', $CVE_FOLIO_SALIDA);
    $sentencia->bindParam(':CVE_CPTO', $ENTRADA);
    $sentencia->execute();
    $row=$sentencia->fetch(PDO::FETCH_ASSOC);
    $DESTINO=$row['ALMACEN'];

    } 
?>
<body>
    <page>
<h1 style="margin-left: 20%; font-size:25px;margin-top:1%; margin-bottom:-1.5%;">SUMINISTROS MEDICOS DE MEXICO</h1>

<div class="col-row">
    <div class="row card-panel bfont" >
     <div style="margin-bottom:1%; line-height:1%" >
     <p class="col s4" style="line-height:1%">Almacén de origen: <?php echo $ORIGEN ?></p>
    <p class="col s4" style="line-height:1%">Movimiento de salida: <?php echo $SALIDA?></p>
    <p  class="col s4" style="line-height:1%">Salida x traspaso</p>
     </div>  
     <p class="col s4" style="line-height:1%">Almacén de destino: <?php echo $DESTINO ?></p>
    <p class="col s4" style="line-height:1%">Movimiento de entrada: <?php echo  $ENTRADA ?></p>
    <p  class="col s4" style="line-height:1%">Entrada x traspaso</p>
     <div>
        <div>
            <p class="col s4">Fecha: <?php echo  $fecha_f ?> </p>
            <p class="col s4">Documento: <?php echo  $REFERENCIA ?></p>
        </div>

     </div> 
        
    </div>
    
</div>
<table style="width:90%;">
<tbody>
    <thead>
    <th >CANTIDAD</th>
    <th>CLAVE</th>
    <th>DESCRIPCION</th>
    <th>COSTO</th>
    <th>IMPORTE</th>
    </thead>
<?php 
    $sentencia_inve=$base_de_datos->prepare("SELECT M.ALMACEN,M.CVE_ART,M.NUM_MOV,M.FECHAELAB,M.REFER,M.CANT, 
    M.CVE_FOLIO, M.CVE_CPTO, M.COSTO,I.CVE_ART,I.DESCR 
    FROM MINVE01 M, INVE01 I WHERE  M.CVE_FOLIO = :CVE_FOLIO_SALIDA AND M.CVE_ART = I.CVE_ART AND M.CVE_CPTO=:CVE_CPTO ORDER BY M.CVE_CPTO ASC");
    $sentencia_inve->bindParam(':CVE_FOLIO_SALIDA', $CVE_FOLIO_SALIDA);
    $sentencia_inve->bindParam(':CVE_CPTO', $SALIDA);
    $sentencia_inve->execute();
    $suma_importe=0;

    while($row2=$sentencia_inve->fetch(PDO::FETCH_ASSOC)){
        $CVE_ART_PDF=$row2['CVE_ART'];
        $CANTIDAD_PDF=$row2['CANT'];
        $DESCR=$row2['DESCR'];
        $COSTO_PDF=$row2['COSTO'];
        $IMPORTE_PDF=$CANTIDAD_PDF*$COSTO_PDF;
        $REFER=$row2['REFER'];
        $suma_importe+=number_format($IMPORTE_PDF,2,'.','');
        
?>
<tr>
<td><?php echo $CANTIDAD_PDF  ?> 
<input type="hidden" value="<?php echo $REFER ?>" id="documento">
</td>
<td><?php echo $CVE_ART_PDF  ?> </td>
<td><?php echo $DESCR  ?> </td>
<td>$<?php echo number_format($COSTO_PDF,2,".",",")  ?> </td> 
<td>$<?php echo number_format($IMPORTE_PDF,2,".",",")  ?> </td>
</tr>
  


<?php }?>
<tr>
    <td></td>
    <td></td>
    <td></td>
    <td>IMPORTE TOTAL</td>
    <td style="border-top:2px solid black" ><b>$<?php echo number_format($suma_importe,2,".",",") ?></b></td>
</tr>  
</tbody>
</table>
    </page>
</body>
<?php  

// $htmlContent = ob_get_clean();

// $pdf = new Html2Pdf('P','Letter','es', false, 'UTF-8');//-
// $pdf->writeHTML($htmlContent); 
// $pdf->Output(); 
?>
<script>

toPdf();
function toPdf(){
documento=document.getElementById('documento').value;
const $elementoParaConvertir = document.body; // <-- Aquí puedes elegir cualquier elemento del DOM
html2pdf()
    .set({
        margin: .3,
        filename: 'Movi_inve_'+documento+'.pdf',
        image: {
            type: 'jpeg',
            quality: 0.98
        },
        html2canvas: {
            scale: 3, // A mayor escala, mejores gráficos, pero más peso
            letterRendering: true,
        },
        jsPDF: {
            unit: "in",
            format: "letter",
            orientation: 'portrait' // landscape o portrait
        }
    })
    .from($elementoParaConvertir)
    .save()
    .catch(err => console.log(err));

}
</script>
</html>




