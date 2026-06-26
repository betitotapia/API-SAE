<?php
date_default_timezone_set("America/Mexico_City");

require_once "includes/auth.php";
require_login();
require_once "includes/api.php";

$fInicio = $_GET['f_inicio'] ?? '';
$fFinal = $_GET['f_final'] ?? '';

if ($fInicio === '' || $fFinal === '') {
    http_response_code(400);
    echo 'Selecciona fecha de inicio y fecha final.';
    exit;
}

$api = new SAEApi();
$recepcionesApi = $api->recepciones($fInicio, $fFinal);
$recepciones = $recepcionesApi['data'] ?? [];

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=reporte_recepciones.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "\xEF\xBB\xBF";
?>

<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>FECHA DE RECEPCION</th>
                <th>DOCUMENTO</th>
                <th>REFERENCIA PROVEEDOR</th>
                <th>PROVEEDOR</th>
                <th>SKU</th>
                <th>REFERENCIA</th>
                <th>DESCRIPCION</th>
                <th>RECIBIDAS</th>
                <th>ALMACEN</th>
                <th>OBSERVACIONES</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recepciones as $row): ?>
                <?php
                $fecha = $row['FECHA_DOC'] ?? '';
                $dateDoc = $fecha !== '' ? date_create($fecha) : false;
                $fechaTexto = $dateDoc ? date_format($dateDoc, 'd/m/Y') : $fecha;
                ?>
                <tr>
                    <td><?= htmlspecialchars($fechaTexto) ?></td>
                    <td><?= htmlspecialchars($row['CVE_DOC'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['SU_REFER'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['PROVEEDOR'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['CVE_ART'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['CVE_ALTER'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['DESCR'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['CANT'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['NUM_ALMA'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['OBSERVACIONES'] ?? 'SIN OBSERVACIONES') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
