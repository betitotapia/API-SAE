<?php
require_once "includes/auth.php";
require_admin();
require_once "includes/api.php";

$api = new SAEApi();
$clientesApi = $api->clientes();
$clientes = $clientesApi['data'] ?? [];

include_once "includes/header.php";
?>

<body>
<?php include_once "includes/navbar.php"; ?>

<div class="container-fluid">
<div class="row">
    <div class="col-12">
        <h1>CATALOGO DE CLIENTES</h1>

        <a href="./excel_clientes.php" class="btn small green z-depth-2" target="_blank">
            Descargar Reporte Clientes
        </a>

        <br><br>

        <div class="table-responsive">
            <table class="display responsive-card-table" id="myTable">
                <thead class="thead-dark">
                    <tr>
                        <th>CLAVE</th>
                        <th>STATUS</th>
                        <th>NOMBRE</th>
                        <th>NOMBRE COMERCIAL</th>
                        <th>RFC</th>
                        <th>CALLE</th>
                        <th>NO. INT</th>
                        <th>NO. EXT</th>
                        <th>COLONIA</th>
                        <th>C.P.</th>
                        <th>POBLACION</th>
                        <th>MUNICIPIO</th>
                        <th>ESTADO</th>
                        <th>TEL</th>
                        <th>MAIL</th>
                        <th>USO DE CFDI</th>
                        <th>METODO DE PAGO</th>
                        <th>FORMA DE PAGO</th>
                        <th>REGIMEN F</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $cliente): ?>
                        <?php
                        $status = ($cliente['STATUS'] ?? '') === 'A' ? 'ACTIVO' : 'INACTIVO';
                        $nombre = $cliente['NOMBRE'] ?? '';
                        $clave = $cliente['CLAVE'] ?? '';
                        ?>
                        <tr
                            data-card-title="<?= htmlspecialchars($nombre) ?>"
                            data-card-subtitle="<?= htmlspecialchars($clave) ?>"
                        >
                            <td class="mobile-card-hide" data-label="Clave"><?= htmlspecialchars($clave) ?></td>
                            <td data-label="Status"><?= htmlspecialchars($status) ?></td>
                            <td class="mobile-card-hide" data-label="Nombre"><?= htmlspecialchars($nombre) ?></td>
                            <td data-label="Nombre comercial"><?= htmlspecialchars($cliente['NOMBRECOMERCIAL'] ?? '') ?></td>
                            <td data-label="RFC"><?= htmlspecialchars($cliente['RFC'] ?? '') ?></td>
                            <td data-label="Calle"><?= htmlspecialchars($cliente['CALLE'] ?? '') ?></td>
                            <td data-label="No. int"><?= htmlspecialchars($cliente['NUMINT'] ?? '') ?></td>
                            <td data-label="No. ext"><?= htmlspecialchars($cliente['NUMEXT'] ?? '') ?></td>
                            <td data-label="Colonia"><?= htmlspecialchars($cliente['COLONIA'] ?? '') ?></td>
                            <td data-label="C.P."><?= htmlspecialchars($cliente['CODIGO'] ?? '') ?></td>
                            <td data-label="Poblacion"><?= htmlspecialchars($cliente['LOCALIDAD'] ?? '') ?></td>
                            <td data-label="Municipio"><?= htmlspecialchars($cliente['MUNICIPIO'] ?? '') ?></td>
                            <td data-label="Estado"><?= htmlspecialchars($cliente['ESTADO'] ?? '') ?></td>
                            <td data-label="Tel"><?= htmlspecialchars($cliente['TELEFONO'] ?? '') ?></td>
                            <td data-label="Mail"><?= htmlspecialchars($cliente['EMAILPRED'] ?? '') ?></td>
                            <td data-label="Uso CFDI"><?= htmlspecialchars($cliente['USO_CFDI'] ?? '') ?></td>
                            <td data-label="Metodo pago"><?= htmlspecialchars($cliente['METODODEPAGO'] ?? '') ?></td>
                            <td data-label="Forma pago"><?= htmlspecialchars($cliente['FORMADEPAGOSAT'] ?? '') ?></td>
                            <td data-label="Regimen F"><?= htmlspecialchars($cliente['REG_FISC'] ?? '') ?></td>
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
