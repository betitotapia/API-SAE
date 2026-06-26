<?php
require_once "includes/api.php";

$api = new SAEApi();
$almacenesApi = $api->almacenes();
$almacenes = $almacenesApi['data'] ?? [];

include_once "includes/header.php";
?>

<body>
<?php include_once "includes/navbar.php"; ?>

<div class="container-fluid">
<div class="row">
    <div class="col-12">
        <h1>Lista de Almacenes</h1>

        <a href="./excel_almacen_todos.php" class="btn small green z-depth-2" target="_blank">
            Descargar Reporte Excel
        </a>

        <br><br>

        <div class="table-responsive">
            <table class="display responsive-card-table" id="myTable">
                <thead class="thead-dark">
                    <tr>
                        <th>CVE_ALM</th>
                        <th>DESCR</th>
                        <th>ENCARGADO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($almacenes as $almacen): ?>
                        <tr
                            data-card-title="<?= htmlspecialchars($almacen['DESCR'] ?? '') ?>"
                            data-card-subtitle="<?= htmlspecialchars($almacen['CVE_ALM'] ?? '') ?>"
                        >
                            <td data-label="CVE_ALM"><?= htmlspecialchars($almacen['CVE_ALM'] ?? '') ?></td>
                            <td data-label="DESCR"><?= htmlspecialchars($almacen['DESCR'] ?? '') ?></td>
                            <td data-label="ENCARGADO"><?= htmlspecialchars($almacen['ENCARGADO'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<script>
var tabla = document.querySelector("#myTable");
var dataTable = new DataTable(tabla);
</script>
</body>
</html>
