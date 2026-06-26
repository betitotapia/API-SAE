<?php
require_once __DIR__ . "/../includes/auth.php";
require_login();
require_once __DIR__ . "/../includes/api.php";

$fInicio = $_POST['f_inicio'] ?? '';
$fFinal = $_POST['f_final'] ?? '';

if ($fInicio === '' || $fFinal === '') {
    echo '<div class="red-text">Selecciona fecha de inicio y fecha final.</div>';
    exit;
}

try {
    $api = new SAEApi();
    $recepcionesApi = $api->recepciones($fInicio, $fFinal);
    $recepciones = $recepcionesApi['data'] ?? [];
} catch (Throwable $e) {
    echo '<div class="red-text">Error al consultar recepciones en API SAE.</div>';
    exit;
}
?>

<div class="table-responsive">
    <table class="display responsive-card-table" id="myTable">
        <thead class="thead-dark">
            <tr>
                <th>FECHA DE RECEPCION</th>
                <th>DOCUMENTO</th>
                <th>REFERENCIA PROVEEDOR</th>
                <th>PROVEEDOR</th>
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
                <tr
                    data-card-title="<?= htmlspecialchars($row['CVE_DOC'] ?? '') ?>"
                    data-card-subtitle="<?= htmlspecialchars($row['CVE_ART'] ?? '') ?>"
                >
                    <td data-label="Fecha recepcion"><?= htmlspecialchars($fechaTexto) ?></td>
                    <td class="mobile-card-hide" data-label="Documento"><?= htmlspecialchars($row['CVE_DOC'] ?? '') ?></td>
                    <td data-label="Refer. proveedor"><?= htmlspecialchars($row['SU_REFER'] ?? '') ?></td>
                    <td data-label="Proveedor"><?= htmlspecialchars($row['PROVEEDOR'] ?? '') ?></td>
                    <td class="mobile-card-hide" data-label="Referencia"><?= htmlspecialchars($row['CVE_ART'] ?? '') ?></td>
                    <td data-label="Descripcion"><?= htmlspecialchars($row['DESCR'] ?? '') ?></td>
                    <td data-label="Recibidas"><?= htmlspecialchars($row['CANT'] ?? '') ?></td>
                    <td data-label="Almacen"><?= htmlspecialchars($row['NUM_ALMA'] ?? '') ?></td>
                    <td data-label="Observaciones"><?= htmlspecialchars($row['OBSERVACIONES'] ?? 'SIN OBSERVACIONES') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
var tabla = document.querySelector("#myTable");
var dataTable = new DataTable(tabla);
</script>
