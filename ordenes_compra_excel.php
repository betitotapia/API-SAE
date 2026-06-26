<?php
date_default_timezone_set("America/Mexico_City");
ini_set('memory_limit', '1200M');
set_time_limit(300);

require_once "includes/auth.php";
require_login();
require_once "includes/api.php";

$fInicio = $_GET['f_inicio'] ?? '';
$fFinal = $_GET['f_final'] ?? '';
$q = $_GET['q'] ?? '';
$statusFiltro = $_GET['status'] ?? '';
$limit = $_GET['limit'] ?? '500';

$api = new SAEApi();
$ordenesApi = $api->ordenesCompraItems([
    'f_inicio' => $fInicio,
    'f_final' => $fFinal,
    'q' => $q,
    'status' => $statusFiltro,
    'limit' => $limit,
]);
$items = $ordenesApi['data'] ?? [];

function fecha_excel_oc($fecha)
{
    if (empty($fecha)) {
        return '';
    }

    $date = date_create($fecha);
    return $date ? date_format($date, 'd/m/Y') : $fecha;
}

function status_excel_oc($status)
{
    $map = [
        'E' => 'EMITIDA',
        'C' => 'CANCELADA',
        'O' => 'ORIGINAL',
        'A' => 'ABIERTA',
    ];

    return $map[$status] ?? $status;
}

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=ordenes_compra_items.xls");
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
                <th>FECHA CREACION</th>
                <th>FECHA DOCUMENTO</th>
                <th>FECHA RECEPCION</th>
                <th>FECHA CANCELACION</th>
                <th>DOCUMENTO</th>
                <th>STATUS</th>
                <th>REFER_PROVEEDOR</th>
                <th>PROVEEDOR</th>
                <th>SKU</th>
                <th>REFERENCIA</th>
                <th>DESCRIPCION</th>
                <th>ORDENADAS</th>
                <th>PENDIENTES</th>
                <th>UNIDAD</th>
                <!-- <th>COSTO</th> -->
                <th>OBSERVACIONES</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><?= htmlspecialchars(fecha_excel_oc($row['FECHA_CREACION'] ?? '')) ?></td>
                    <td><?= htmlspecialchars(fecha_excel_oc($row['FECHA_DOCUMENTO'] ?? '')) ?></td>
                    <td><?= htmlspecialchars(fecha_excel_oc($row['FECHA_RECEPCION'] ?? '')) ?></td>
                    <td><?= htmlspecialchars(fecha_excel_oc($row['FECHA_CANCELACION'] ?? '')) ?></td>
                    <td><?= htmlspecialchars($row['CVE_DOC'] ?? '') ?></td>
                    <td><?= htmlspecialchars(status_excel_oc($row['STATUS'] ?? '')) ?></td>
                    <td><?= htmlspecialchars($row['SU_REFER'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['PROVEEDOR'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['CVE_ART'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['CVE_ALTER'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['DESCR'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['CANT'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['PXR'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['UNI_MED'] ?? '') ?></td>
                    <!-- <td><?= htmlspecialchars(number_format((float)($row['COST'] ?? 0), 2)) ?></td> -->
                    <td><?= htmlspecialchars($row['OBSERVACIONES'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
