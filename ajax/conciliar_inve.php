<?php
include '../conexion.php';

$verificacion=$base_de_datos->prepare("UPDATE [SAE800EMPRESA02].[dbo].[MULT02]
SET EXIST = subquery.SUMA_CANTIDAD FROM (SELECT CVE_ART, CVE_ALM, SUM(CANTIDAD) AS SUMA_CANTIDAD
FROM [SAE800EMPRESA02].[dbo].LTPD02 GROUP BY CVE_ART, CVE_ALM) 
AS subquery WHERE [SAE800EMPRESA02].[dbo].[MULT02].CVE_ART = subquery.CVE_ART
AND [SAE800EMPRESA02].[dbo].[MULT02].CVE_ALM = subquery.CVE_ALM ");

$verificacion->execute();

$verificacion2=$base_de_datos->prepare("UPDATE [SAE800EMPRESA02].[dbo].[INVE02]
SET EXIST = subquery.SUMA_EXIST FROM (SELECT CVE_ART, SUM(EXIST) AS SUMA_EXIST
FROM [SAE800EMPRESA02].[dbo].MULT02 GROUP BY CVE_ART ) AS subquery
WHERE [SAE800EMPRESA02].[dbo].[INVE02].CVE_ART = subquery.CVE_ART");

$verificacion2->execute();

if($verificacion && $verificacion2){
    echo "El inventario se actualizo correctamente ";
    return;
}

?>