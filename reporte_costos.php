<?php
header("Content-Type: application/xls; charset=iso-8859-1");
header("Content-Disposition: attachment; filename=back_orders.xls");
include_once"conexion.php";
$sentencia = $base_de_datos->query("SELECT * FROM   [SAE800EMPRESA01].[dbo].[COMPO01], [SAE800EMPRESA01].[dbo].[PAR_COMPO01], [SAE800EMPRESA01].[dbo].[CVES_ALTER01], [SAE800EMPRESA01].[dbo].[INVE01] WHERE  [SAE800EMPRESA01].[dbo].[COMPO01].[CVE_DOC] = [SAE800EMPRESA01].[dbo].[PAR_COMPO01].[CVE_DOC] AND [SAE800EMPRESA01].[dbo].[PAR_COMPO01].[CVE_ART]= [SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ART] AND [SAE800EMPRESA01].[dbo].[CVES_ALTER01].[CVE_ART]=[SAE800EMPRESA01].[dbo].[INVE01].[CVE_ART] AND [SAE800EMPRESA01].[dbo].[PAR_COMPO01].[PXR] > 0 AND [SAE800EMPRESA01].[dbo].[COMPO01].[STATUS]='E' ORDER BY [SAE800EMPRESA01].[dbo].[COMPO01].[FECHA_DOC] ASC");
$productos= $sentencia->fetchAll(PDO::FETCH_OBJ);

 
?>