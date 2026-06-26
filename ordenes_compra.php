<?php
ini_set('memory_limit', '1200M');
set_time_limit(300);

require_once "includes/api.php";

$fInicio = $_GET['f_inicio'] ?? '';
$fFinal = $_GET['f_final'] ?? '';
$q = $_GET['q'] ?? '';
$statusFiltro = $_GET['status'] ?? '';
$limit = $_GET['limit'] ?? '500';
$buscar = ($_GET['buscar'] ?? '') === '1';
$debug = ($_GET['debug'] ?? '') === '1';
$items = [];
$error = '';
$total = 0;

if ($buscar) {
    try {
        $api = new SAEApi();
        $ordenesApi = $api->ordenesCompraItems([
            'f_inicio' => $fInicio,
            'f_final' => $fFinal,
            'q' => $q,
            'status' => $statusFiltro,
            'limit' => $limit,
        ]);
        $items = $ordenesApi['data'] ?? [];
        $total = $ordenesApi['total'] ?? count($items);
    } catch (Throwable $e) {
        $error = $debug ? $e->getMessage() : 'Error al consultar ordenes de compra.';
    }
}

include_once "includes/header.php";

function fecha_oc($fecha)
{
    if (empty($fecha)) {
        return '';
    }

    $date = date_create($fecha);
    return $date ? date_format($date, 'd/m/Y') : $fecha;
}

function status_oc($status)
{
    $map = [
        'E' => 'EMITIDA',
        'C' => 'CANCELADA',
        'O' => 'ORIGINAL',
        'A' => 'ABIERTA',
    ];

    return $map[$status] ?? $status;
}
?>

<body>
<?php include_once "includes/navbar.php"; ?>

<div class="container-fluid">
<div class="row">
    <div class="col-12">
        <h1 style="font-size:28px;">Items de Ordenes de Compra</h1>

        <form method="get" class="row" style="margin-top: 12px;">
            <input type="hidden" name="buscar" value="1">

            <div class="input-field col s12 m2">
                <input type="date" id="f_inicio" name="f_inicio" value="<?= htmlspecialchars($fInicio) ?>">
                <label class="active" for="f_inicio">Fecha inicio</label>
            </div>

            <div class="input-field col s12 m2">
                <input type="date" id="f_final" name="f_final" value="<?= htmlspecialchars($fFinal) ?>">
                <label class="active" for="f_final">Fecha final</label>
            </div>

            <div class="input-field col s12 m3">
                <input type="text" id="q" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Documento, proveedor, SKU o descripcion">
                <label class="active" for="q">Buscar</label>
            </div>

            <div class="input-field col s12 m2">
                <select name="status" class="browser-default">
                    <option value="" <?= $statusFiltro === '' ? 'selected' : '' ?>>Todos los status</option>
                    <option value="E" <?= $statusFiltro === 'E' ? 'selected' : '' ?>>Emitidas</option>
                    <option value="C" <?= $statusFiltro === 'C' ? 'selected' : '' ?>>Canceladas</option>
                    <option value="O" <?= $statusFiltro === 'O' ? 'selected' : '' ?>>Originales</option>
                    <option value="A" <?= $statusFiltro === 'A' ? 'selected' : '' ?>>Abiertas</option>
                </select>
            </div>

            <div class="input-field col s12 m1">
                <select name="limit" class="browser-default">
                    <?php foreach ([100, 500, 1000, 2500, 5000] as $option): ?>
                        <option value="<?= $option ?>" <?= (string)$limit === (string)$option ? 'selected' : '' ?>><?= $option ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="input-field col s12 m2">
                <button type="submit" class="btn">Buscar</button>
                <button
                    type="submit"
                    class="btn green"
                    formaction="ordenes_compra_excel.php"
                    formtarget="_blank"
                >
                    Excel
                </button>
                <a href="ordenes_compra.php" class="btn grey darken-1">Limpiar</a>
            </div>
        </form>

        <?php if (!$buscar): ?>
            <p class="grey-text text-darken-1">Usa los filtros y presiona Buscar. Por rendimiento, esta pantalla no carga todas las ordenes al abrir.</p>
        <?php elseif ($error !== ''): ?>
            <div class="red-text"><?= htmlspecialchars($error) ?></div>
        <?php else: ?>
            <p class="grey-text text-darken-1"><?= htmlspecialchars($total) ?> partida(s) encontradas. Limite actual: <?= htmlspecialchars($limit) ?>.</p>
            <a
                href="ordenes_compra_excel.php?<?= htmlspecialchars(http_build_query([
                    'f_inicio' => $fInicio,
                    'f_final' => $fFinal,
                    'q' => $q,
                    'status' => $statusFiltro,
                    'limit' => $limit,
                ])) ?>"
                class="btn small green z-depth-2"
                target="_blank"
            >
                Exportar Excel
            </a>
            <br><br>
        <?php endif; ?>

        <?php if ($buscar && $error === ''): ?>
            <div class="table-responsive">
                <table class="display responsive-card-table" id="myTable">
                    <thead class="thead-dark">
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
                            <?php
                            $doc = $row['CVE_DOC'] ?? '';
                            $sku = $row['CVE_ART'] ?? '';
                            $status = status_oc($row['STATUS'] ?? '');
                            ?>
                            <tr data-card-title="<?= htmlspecialchars($doc) ?>" data-card-subtitle="<?= htmlspecialchars($sku) ?>">
                                <td data-label="Fecha creacion"><?= htmlspecialchars(fecha_oc($row['FECHA_CREACION'] ?? '')) ?></td>
                                <td data-label="Fecha documento"><?= htmlspecialchars(fecha_oc($row['FECHA_DOCUMENTO'] ?? '')) ?></td>
                                <td data-label="Fecha recepcion"><?= htmlspecialchars(fecha_oc($row['FECHA_RECEPCION'] ?? '')) ?></td>
                                <td data-label="Fecha cancelacion"><?= htmlspecialchars(fecha_oc($row['FECHA_CANCELACION'] ?? '')) ?></td>
                                <td class="mobile-card-hide" data-label="Documento"><?= htmlspecialchars($doc) ?></td>
                                <td data-label="Status"><?= htmlspecialchars($status) ?></td>
                                <td data-label="Refer. proveedor"><?= htmlspecialchars($row['SU_REFER'] ?? '') ?></td>
                                <td data-label="Proveedor"><?= htmlspecialchars($row['PROVEEDOR'] ?? '') ?></td>
                                <td class="mobile-card-hide" data-label="SKU"><?= htmlspecialchars($sku) ?></td>
                                <td data-label="Referencia"><?= htmlspecialchars($row['CVE_ALTER'] ?? '') ?></td>
                                <td data-label="Descripcion"><?= htmlspecialchars($row['DESCR'] ?? '') ?></td>
                                <td data-label="Ordenadas"><?= htmlspecialchars($row['CANT'] ?? '') ?></td>
                                <td data-label="Pendientes"><?= htmlspecialchars($row['PXR'] ?? '') ?></td>
                                <td data-label="Unidad"><?= htmlspecialchars($row['UNI_MED'] ?? '') ?></td>
                                <!-- <td data-label="Costo"><?= htmlspecialchars(number_format((float)($row['COST'] ?? 0), 2)) ?></td> -->
                                <td data-label="Observaciones"><?= htmlspecialchars($row['OBSERVACIONES'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
</div>

<?php if ($buscar && $error === ''): ?>
<script>
var tabla = document.querySelector("#myTable");
var dataTable = new DataTable(tabla);
</script>
<?php endif; ?>
</body>
</html>
