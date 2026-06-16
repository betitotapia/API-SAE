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
       
      .break-after {
    display: block;
    page-break-after: always;
}
.break-before {
    display: block;
    page-break-before: always;
   
}
    </style>
<?php 
   
    include "../conexion.php";
    // require_once '../vendor/autoload.php';
    // use Spipu\Html2Pdf\Html2Pdf;

    
    if(isset($_GET['REFER'])) {


    $REFER=($_GET['REFER']);
    $SALIDA=58;
    $ENTRADA=7;
    $TIPO_DOC='M';

    //echo "<script>alert('estamos dentro del if')</script>";

    $sentencia=$base_de_datos->prepare("SELECT M.ALMACEN, M.CVE_FOLIO, M.CVE_CPTO,M.FECHA_DOCU,M.REFER FROM MINVE01 M WHERE  M.REFER = :REFER AND M.TIPO_DOC=:TIPO_DOC ");
    $sentencia->bindParam(':REFER', $REFER);
    $sentencia->bindParam(':TIPO_DOC', $TIPO_DOC);
    $sentencia->execute();
    while ($row=$sentencia->fetch(PDO::FETCH_ASSOC)){

    if($row['CVE_CPTO']==58){
        $ORIGEN=$row['ALMACEN'];
    }else if ($row['CVE_CPTO']==7){
        $DESTINO=$row['ALMACEN'];
    }
    $FECHA_ELAB=$row['FECHA_DOCU'];
    $fecha_f=date('d/m/Y', strtotime($FECHA_ELAB));
    $REFERENCIA=$row['REFER'];
    }
   
?>
<body>
    <page class="break-after" >
<h1 style="margin-left: 20%; font-size:25px;margin-top:1%; margin-bottom:-1.5%;">SUMINISTROS MEDICOS DE MEXICO</h1>

<div class="col-row">
    <div class="row card-panel bfont" >
     <div style="margin-bottom:1%; line-height:1%" >
     <p class="col s4" style="line-height:1%"></p>
     <p class="col s4" style="line-height:1%"></p>   
     <p class="col s4" style="line-height:1%">Nota de entrada: <?php echo  $REFERENCIA?></p>
     </div>  
     <p class="col s4" style="line-height:1%"></p>
    <p class="col s4" style="line-height:1%"></p>
    <p  class="col s4" style="line-height:1%">FECHA: <?php echo  $fecha_f ?></p>
     <div>
        <div>
            <p class="col s4">Concepto: <?php echo $SALIDA ?>&nbsp&nbsp&nbsp&nbsp Salida x traspaso</p>
            <p class="col s4"></p>
            <p class="col s4">Almacén: <?php echo $ORIGEN?></p>
        </div>

     </div> 
        
    </div>
    
</div>
<table style="width:90%;">
<tbody>
    <thead>
    <th>Clave</th>
    <th>Clave alterna</th>
    <th>Descripción</th>
    <th>Lote</th>
    <th>Caducidad</th>
    <th>Documento</th>
    <th>Cantidad</th>
    </thead>
<?php 
    $sentencia_inve=$base_de_datos->prepare("SELECT M.CVE_ART, M.ALMACEN,M.NUM_MOV,M.FECHAELAB,M.REFER,M.CANT,M.E_LTPD,
    M.CVE_FOLIO, M.CVE_CPTO, LOTE.CVE_ART, LOTE.REG_LTPD, LOTE.FCHCADUC, LOTE.LOTE, E.E_LTPD, E.REG_LTPD
    FROM [SAE800EMPRESA01].[dbo].[MINVE01] M 
	INNER JOIN [SAE800EMPRESA01].[dbo].[ENLACE_LTPD01] E ON M.E_LTPD = E.E_LTPD
    INNER JOIN [SAE800EMPRESA01].[dbo].[LTPD01] LOTE ON E.REG_LTPD = LOTE.REG_LTPD 
    WHERE  M.REFER= :REFER AND CVE_CPTO = :CVE_CPTO ORDER BY NUM_MOV DESC");
    $sentencia_inve->bindParam(':REFER', $REFER);
    $sentencia_inve->bindParam(':CVE_CPTO', $SALIDA);
    $sentencia_inve->execute();

    
    
    //INVE01 I WHERE  M.CVE_FOLIO = :CVE_FOLIO_SALIDA AND M.CVE_ART = I.CVE_ART AND M.CVE_CPTO=:CVE_CPTO ORDER BY M.CVE_CPTO ASC");
   
    while($row2=$sentencia_inve->fetch(PDO::FETCH_ASSOC)){
        $CVE_ART_SALIDA=$row2['CVE_ART'];
        //$CVE_ALTER_SALIDA=$row2['CVE_ALTER'];
        $CANTIDAD_SALIDA=$row2['CANT'];
        $LOTE_SALIDA=$row2['LOTE'];
        $CADUCIDAD_SALIDA=$row2['FCHCADUC'];
        $FECHA_F=date('d/m/Y', strtotime($CADUCIDAD_SALIDA));
        $ALMACEN_SALIDA=$row2['ALMACEN'];
        $REFER=$row2['REFER'];
        
        $inve01=$base_de_datos->prepare("SELECT CVE_ART, DESCR FROM INVE01 WHERE CVE_ART = :CVE_ART");
        $inve01->bindParam(':CVE_ART', $CVE_ART_SALIDA);
        $inve01->execute();
        $row_inve=$inve01->fetch(PDO::FETCH_ASSOC);
        $DESCR_SALIDA=$row_inve['DESCR'];

        $alter01=$base_de_datos->prepare("SELECT CVE_ALTER FROM CVES_ALTER01 WHERE CVE_ART = :CVE_ART");
        $alter01->bindParam(':CVE_ART', $CVE_ART_SALIDA);
        $alter01->execute();
        $row_alter=$alter01->fetch(PDO::FETCH_ASSOC);
        $CVE_ALTER_SALIDA=$row_alter['CVE_ALTER'];

?>
<tr>
<td><?php echo $CVE_ART_SALIDA  ?> 
</td>
<td><?php echo $CVE_ALTER_SALIDA  ?> </td>
<td><?php echo $DESCR_SALIDA ?> </td>
<td><?php echo $LOTE_SALIDA  ?> </td>
<td><?php echo $FECHA_F  ?> </td>
<td><?php echo $REFER ?></td>
<td><?php echo $CANTIDAD_SALIDA  ?> </td>
</tr>
  


<?php }?>
  
</tbody>
</table>
    </page >
    <h1 style="margin-left: 20%; font-size:25px;margin-top:1%; margin-bottom:-1.5%;">SUMINISTROS MEDICOS DE MEXICO</h1>

<div class="col-row">
    <div class="row card-panel bfont" >
     <div style="margin-bottom:1%; line-height:1%" >
     <p class="col s4" style="line-height:1%"></p>
     <p class="col s4" style="line-height:1%"></p>   
     <p class="col s4" style="line-height:1%">Nota de entrada: <?php echo  $REFERENCIA?></p>
     </div>  
     <p class="col s4" style="line-height:1%"></p>
    <p class="col s4" style="line-height:1%"></p>
    <p  class="col s4" style="line-height:1%">FECHA: <?php echo  $fecha_f ?></p>
     <div>
        <div>
            <?php
            $PARAMETRO=7;
            $sentencia=$base_de_datos->prepare("SELECT M.ALMACEN, M.CVE_FOLIO, M.CVE_CPTO FROM MINVE01 M WHERE  M.REFER=:REFER AND M.CVE_CPTO=:CPTO ");
            $sentencia->bindParam(':REFER', $REFER);
            $sentencia->bindParam(':CPTO', $PARAMETRO);
            $sentencia->execute();
            $row=$sentencia->fetch(PDO::FETCH_ASSOC);
            if($row['CVE_CPTO']=7){
                    $DESTINO=$row['ALMACEN'];
            }
            ?>
            <p class="col s4">Concepto: <?php echo $ENTRADA ?>&nbsp&nbsp&nbsp&nbsp Entrada x traspaso</p>
            <p class="col s4"></p>
            <p class="col s4">Almacén: <?php echo $DESTINO ?></p>
        </div>

     </div> 
        
    </div>
    
</div>
<table style="width:90%;">
<tbody>
    <thead>
    <th>Clave</th>
    <th>Clave alterna</th>
    <th>Descripción</th>
    <th>Lote</th>
    <th>Caducidad</th>
    <th>Documento</th>
    <th>Cantidad</th>
    </thead>
<?php 
    $PARAMETRO=7;
    $sentencia_inve2=$base_de_datos->prepare("SELECT M.CVE_ART, M.ALMACEN,M.NUM_MOV,M.FECHAELAB,M.REFER,M.CANT,M.E_LTPD,
    M.CVE_FOLIO, M.CVE_CPTO, LOTE.CVE_ART, LOTE.REG_LTPD, LOTE.FCHCADUC, LOTE.LOTE, E.E_LTPD, E.REG_LTPD
    FROM [SAE800EMPRESA01].[dbo].[MINVE01] M 
	INNER JOIN [SAE800EMPRESA01].[dbo].[ENLACE_LTPD01] E ON M.E_LTPD = E.E_LTPD
    INNER JOIN [SAE800EMPRESA01].[dbo].[LTPD01] LOTE ON E.REG_LTPD = LOTE.REG_LTPD 
    WHERE  (M.CVE_FOLIO = :CVE_FOLIO_SALIDA OR M.REFER=:REFER) AND CVE_CPTO = :CVE_CPTO ORDER BY NUM_MOV DESC");
    $sentencia_inve2->bindParam(':CVE_FOLIO_SALIDA', $CVE_FOLIO_SALIDA);
    $sentencia_inve2->bindParam(':REFER', $REFER);
    $sentencia_inve2->bindParam(':CVE_CPTO', $PARAMETRO);
    $sentencia_inve2->execute();

    
    
    //INVE01 I WHERE  M.CVE_FOLIO = :CVE_FOLIO_SALIDA AND M.CVE_ART = I.CVE_ART AND M.CVE_CPTO=:CVE_CPTO ORDER BY M.CVE_CPTO ASC");
   
    while($row3=$sentencia_inve2->fetch(PDO::FETCH_ASSOC)){
        $CVE_ART_ENTRADA=$row3['CVE_ART'];
        //$CVE_ALTER_SALIDA=$row2['CVE_ALTER'];
        $CANTIDAD_ENTRADA=$row3['CANT'];
        $LOTE_ENTRADA=$row3['LOTE'];
        $CADUCIDAD_ENTRADA=$row3['FCHCADUC'];
        $FECHA_F=date('d/m/Y', strtotime($CADUCIDAD_ENTRADA));
        $ALMACEN_ENTRADA=$row3['ALMACEN'];
        $REFER=$row3['REFER'];
        
        $inve02=$base_de_datos->prepare("SELECT CVE_ART, DESCR FROM INVE01 WHERE CVE_ART = :CVE_ART");
        $inve02->bindParam(':CVE_ART', $CVE_ART_ENTRADA);
        $inve02->execute();
        $row_inve2=$inve02->fetch(PDO::FETCH_ASSOC);
        $DESCR_ENTRADA=$row_inve2['DESCR'];

        $alter02=$base_de_datos->prepare("SELECT CVE_ALTER FROM CVES_ALTER01 WHERE CVE_ART = :CVE_ART");
        $alter02 ->bindParam(':CVE_ART', $CVE_ART_ENTRADA);
        $alter02->execute();
        $row_alter2=$alter02->fetch(PDO::FETCH_ASSOC);
        $CVE_ALTER_ENTRADA=$row_alter2['CVE_ALTER'];

?>
<tr>
<td><?php echo $CVE_ART_ENTRADA  ?> 
<input type="hidden" value="<?php echo $CVE_FOLIO_SALIDA ?>" id="documento">
</td>
<td><?php echo $CVE_ALTER_ENTRADA  ?> </td>
<td><?php echo $DESCR_ENTRADA ?> </td>
<td><?php echo $LOTE_ENTRADA  ?> </td>
<td><?php echo $FECHA_F  ?> </td>
<td><?php echo $REFER ?></td>
<td><?php echo $CANTIDAD_ENTRADA  ?> </td>
</tr>
  


<?php }?>
  
</tbody>
</table>
    <!----comienza nueva pagina---->    
<page class="">


</page>
</body>
<?php  
    }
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




