<?php
require_once "includes/auth.php";
require_admin();
require_once "includes/api.php";

$api = new SAEApi();
$almacenesApi = $api->almacenes();
$almacenes = $almacenesApi['data'] ?? [];

include_once "includes/header.php";
?>

<body>
<?php include_once "includes/navbar.php"; ?>

<div class="container mt-5">
    <h2>Altas masivas en multialmacen</h2>
    <a href="ALTAS_MULTI_SAE.csv">Descargar archivo muestra</a>

    <form id="uploadForm" enctype="multipart/form-data" class="mt-3">
        <div class="row">
            <div class="input-field col s12 m5">
                <input type="file" name="csv_file" id="csvFile" class="form-control" accept=".csv" required>
            </div>

            <div class="col s12 m5">
                <div class="almacenes-box">
                    <div class="almacenes-title">Almacenes destino</div>
                    <input type="text" id="buscarAlmacen" class="form-control" placeholder="Buscar almacen...">

                    <div class="almacenes-actions">
                        <button type="button" class="btn-small" id="seleccionarTodos">Todos</button>
                        <button type="button" class="btn-small grey darken-1" id="limpiarAlmacenes">Limpiar</button>
                    </div>

                    <div class="almacenes-grid">
                        <table class="striped">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Almacen</th>
                                    <th>Descripcion</th>
                                    <th>Existencias</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($almacenes as $almacen): ?>
                                    <?php
                                    $cveAlm = (string)($almacen['CVE_ALM'] ?? '');
                                    $descr = (string)($almacen['DESCR'] ?? '');
                                    ?>
                                    <tr class="almacen-row" data-search="<?= htmlspecialchars(strtolower($cveAlm . ' ' . $descr)) ?>">
                                        <td>
                                            <label>
                                                <input type="checkbox" name="almacenes[]" value="<?= htmlspecialchars($cveAlm) ?>">
                                                <span></span>
                                            </label>
                                        </td>
                                        <td><?= htmlspecialchars($cveAlm) ?></td>
                                        <td><?= htmlspecialchars($descr) ?></td>
                                        <td>0</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="input-field col s12 m2">
                <button type="submit" class="btn btn-primary">Subir y Verificar</button>
            </div>
        </div>
    </form>

    <div class="grey-text text-darken-1">
        El CSV debe incluir solo una columna: SKU. Selecciona uno o varios almacenes en esta pantalla.
    </div>

    <div id="resultTable" class="mt-5"></div>
</div>

<script>
$("#buscarAlmacen").on("input", function() {
    var q = this.value.toLowerCase().trim();

    $(".almacen-row").each(function() {
        var text = $(this).data("search") || "";
        $(this).toggle(text.indexOf(q) !== -1);
    });
});

$("#seleccionarTodos").on("click", function() {
    $(".almacen-row:visible input[type='checkbox']").prop("checked", true);
});

$("#limpiarAlmacenes").on("click", function() {
    $(".almacen-row input[type='checkbox']").prop("checked", false);
});

$("#uploadForm").on("submit", function(e) {
    e.preventDefault();

    if ($("input[name='almacenes[]']:checked").length === 0) {
        $("#resultTable").html('<div class="red-text">Selecciona al menos un almacen.</div>');
        return;
    }

    var formData = new FormData(this);

    $.ajax({
        url: 'process_multi.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $("#resultTable").html("Procesando...");
        },
        success: function(data) {
            var result = Array.isArray(data) ? data : JSON.parse(data);
            var tableHtml = '<table class="table table-bordered responsive-card-table"><thead><tr><th>SKU</th><th>Estado</th><th>Almacen</th></tr></thead><tbody>';

            result.forEach(function(item) {
                var rowClass = (item.estado !== 'INSERTADO CORRECTAMENTE') ? 'table-danger' : '';
                tableHtml += '<tr class="' + rowClass + '" data-card-title="' + escapeHtml(item.sku || '') + '" data-card-subtitle="' + escapeHtml(item.almacen || '') + '">' +
                    '<td data-label="SKU">' + escapeHtml(item.sku || '') + '</td>' +
                    '<td data-label="Estado">' + escapeHtml(item.estado || '') + '</td>' +
                    '<td data-label="Almacen">' + escapeHtml(item.almacen || '') + '</td>' +
                '</tr>';
            });

            tableHtml += '</tbody></table>';
            $("#resultTable").html(tableHtml);
        },
        error: function(xhr) {
            var message = 'Error al procesar el archivo.';

            if (xhr.responseText) {
                message += ' ' + xhr.responseText.substring(0, 300);
            }

            $("#resultTable").html('<div class="red-text">' + escapeHtml(message) + '</div>');
        }
    });
});

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function(char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}
</script>
<style>
.almacenes-box {
    border: 1px solid #b9c7d8;
    border-radius: 6px;
    background: #eef5fc;
    padding: 10px;
}

.almacenes-title {
    color: #1f5a89;
    font-weight: 700;
    margin-bottom: 8px;
}

.almacenes-actions {
    display: flex;
    gap: 8px;
    margin: 8px 0;
}

.almacenes-grid {
    max-height: 280px;
    overflow: auto;
    border: 1px solid #c9d6e4;
    background: #fff;
}

.almacenes-grid table {
    margin: 0;
}

.almacenes-grid th {
    position: sticky;
    top: 0;
    background: #dbe9f7;
    z-index: 1;
}

.almacenes-grid td,
.almacenes-grid th {
    padding: 6px 8px;
    font-size: 13px;
}
</style>
</body>
</html>
