<?php
require_once "../includes/api.php";

$api = new SAEApi();
$ordenes = $api->backOrders();

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=back_orders.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "\xEF\xBB\xBF";
?>

<table border="1">
    <thead>
        <tr>
            <th>FECHA ENTREGA</th>
            <th>DOCUMENTO</th>
            <th>REFER_PROVEEDOR</th>
            <th>REFERENCIA</th>
            <th>DESCRIPCION</th>
            <th>ORDENADAS</th>
            <th>PENDIENTES</th>
            <th>UNIDAD</th>
            <th>OBSERVACIONES</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($ordenes['data'] as $row): ?>
            <?php
            $pendientes = (float)($row['PENDIENTES'] ?? $row['PXR'] ?? 0);
            if ($pendientes <= 0) {
                continue;
            }
            ?>
            <tr>
                <td>
                    <?php
                    $fecha = $row['FECHA_DOC'] ?? '';
                    if ($fecha != '') {
                        $date_doc = date_create($fecha);
                        echo $date_doc ? date_format($date_doc, "d/m/Y") : htmlspecialchars($fecha);
                    }
                    ?>
                </td>
                <td><?= htmlspecialchars($row['CVE_DOC'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['SU_REFER'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['CVE_ART'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['DESCR'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['CANT'] ?? '') ?></td>
                <td><?= htmlspecialchars($pendientes) ?></td>
                <td><?= htmlspecialchars($row['UNI_MED'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['OBSERVACIONES'] ?? 'SIN OBSERVACIONES') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
