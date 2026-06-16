<?php
// Conexión a la base de datos
include '../conexion.php';

    // $pdo = new PDO("sqlsrv:server=$host;Database=$db", $user, $pass);
    // $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obtener filtro desde el GET
    $filtro = $_GET['filtro'] ?? '';

    // Determinar consulta según el filtro
    if ($filtro === 'hoy') {
        $query = "SELECT MINVE01.REFER, MINVE01.CVE_ART,MINVE01.TIPO_DOC,MINVE01.NUM_MOV,MINVE01.CVE_CPTO,MINVE01.FECHAELAB,
        MINVE01.ALMACEN,MINVE01.CANT,MINVE01.COSTO,MINVE01.CVE_FOLIO, INVE01.CVE_ART,INVE01.DESCR 
        FROM  MINVE01, INVE01  
        WHERE  MINVE01.CVE_ART=INVE01.CVE_ART AND TIPO_DOC='M'
        AND FECHAELAB = CAST(GETDATE() AS DATE)
        ORDER BY NUM_MOV DESC
        ";
    } elseif ($filtro === 'quince') {
        $query = "SELECT MINVE01.REFER, MINVE01.CVE_ART,MINVE01.TIPO_DOC,MINVE01.NUM_MOV,MINVE01.CVE_CPTO,MINVE01.FECHAELAB,
        MINVE01.ALMACEN,MINVE01.CANT,MINVE01.COSTO,MINVE01.CVE_FOLIO, INVE01.CVE_ART,INVE01.DESCR 
        FROM  MINVE01, INVE01  
        WHERE  MINVE01.CVE_ART=INVE01.CVE_ART AND TIPO_DOC='M'
        AND FECHAELAB < DATEADD(DAY, 1, CAST(GETDATE() AS DATE))
            ORDER BY NUM_MOV DESC
        ";
    } elseif ($filtro === 'mes') {
        $query = "SELECT MINVE01.REFER, MINVE01.CVE_ART,MINVE01.TIPO_DOC,MINVE01.NUM_MOV,MINVE01.CVE_CPTO,MINVE01.FECHAELAB,
        MINVE01.ALMACEN,MINVE01.CANT,MINVE01.COSTO,MINVE01.CVE_FOLIO, INVE01.CVE_ART,INVE01.DESCR 
        FROM  MINVE01, INVE01  
        WHERE  MINVE01.CVE_ART=INVE01.CVE_ART AND TIPO_DOC='M'
        AND FECHAELAB < DATEADD(DAY, 1, CAST(GETDATE() AS DATE))
            ORDER BY NUM_MOV DESC
        ";
    } else {
        echo '<tr><td colspan="6">Filtro no válido.</td></tr>';
        exit;
    }

    // Ejecutar consulta y generar HTML
    $stmt = $base_de_datos->query($query);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "
            <tr>
                <td>{$row['REFER']}</td>
                <td>{$row['CVE_ART']}</td>
                <td>{$row['DESCR']}</td>
                <td>{$row['CVE_CPTO']}</td>
                <td>{$row['ALMACEN']}</td>
                <td>{$row['FECHAELAB']}</td>
                <td>{$row['CANT']}</td>
                <td>{$row['COSTO']}</td>
                <td><a href='traspaso_reimpresion.php?CVE_FOLIO_SALIDA={$row['CVE_FOLIO']}&REFER={$row['REFER']}'><i class='material-icons'>print</i></a></td>
            </tr>
        ";
    }
