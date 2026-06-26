<?php
ini_set('memory_limit', '2400M');
set_time_limit(1500);

require_once "includes/api.php";

$api = new SAEApi();

$cveAlm = $_GET['cve_alm'] ?? '';

$almacenes = $api->almacenes();
$resultado = null;
if ($cveAlm !== '') {
    $resultado = $api->multialmacen($cveAlm);
}


include_once "includes/header.php";
?>

<body>
<?php include_once "includes/navbar.php"; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">

            <h1 style="font-size:28px;">Multialmacén</h1>

            <form method="GET" class="row mb-4">
                <div class="col-md-4">
                    <label>Selecciona almacén</label>
                    <select name="cve_alm" class="form-control" required>
                        <option value="">-- Selecciona un almacén --</option>

                        <?php foreach ($almacenes['data'] as $alm): ?>
                            <option value="<?= htmlspecialchars($alm['CVE_ALM']) ?>"
                                <?= $cveAlm == $alm['CVE_ALM'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($alm['CVE_ALM'] . ' - ' . $alm['DESCR']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        Buscar
                    </button>
                </div>
            </form>

            <?php if ($cveAlm === ''): ?>

                <div class="alert alert-info">
                    Selecciona un almacén para mostrar los productos disponibles.
                </div>

            <?php elseif ($resultado && isset($resultado['data']) && count($resultado['data']) > 0): ?>

                <div class="table-responsive">
                    <table class="display" id="myTable">
                        <thead class="thead-dark">
                            <tr>
                                <th>CLAVE</th>
                                <th>DESCRIPCIÓN</th>
                                <th>ALMACÉN</th>
                                <th>STATUS</th>
                                <th>EXISTENCIA</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultado['data'] as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['CVE_ART'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($row['DESCR'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($row['CVE_ALM'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($row['STATUS'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($row['EXIST'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <script>
                    var tabla = document.querySelector("#myTable");
                    var dataTable = new DataTable(tabla);
                </script>

            <?php else: ?>

                <div class="alert alert-warning">
                    No se encontraron productos disponibles para el almacén seleccionado.
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>