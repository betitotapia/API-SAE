<?php
// alta_productos.php
require_once "includes/auth.php";
require_admin();
include_once "header.php";
?>
<body>
<?php include_once "navbar.php"; ?>

<div class="container mt-5">
    <h2>Subir archivo CSV para alta de productos masiva (SAE)</h2>
    <p class="text-muted">Formato CSV: <b>SKU, DESCRIPCION, COSTO</b></p>
    <a href="ALTAS_SAE.csv">Descargar archivo muestra</a>

    <form id="uploadForm" enctype="multipart/form-data" class="mt-3">
        <div class="mb-3">
            <input type="file" name="csv_file" id="csvFile" class="form-control" accept=".csv" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Si el SKU ya existe:</label>
            <select class="form-select" name="on_exists" id="onExists">
                <option value="skip" selected>Omitir (no modificar)</option>
                <option value="update">Actualizar descripción y costo</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">SUBIR Y PROCESAR</button>
    </form>

    <div id="resultTable" class="mt-4"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$("#uploadForm").on("submit", function(e){
    e.preventDefault();

    const formData = new FormData(this);

    $("#resultTable").html('<div class="alert alert-info">Procesando...</div>');

    $.ajax({
        url: './process_altas.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',

        success: function(resp){
            console.log("RESP:", resp);

            if (!resp || typeof resp.ok === 'undefined') {
                $("#resultTable").html(`
                    <div class="alert alert-danger">
                        Respuesta inesperada del servidor.<br>
                        <pre style="white-space:pre-wrap;background:#111;color:#0f0;padding:10px;">
${JSON.stringify(resp, null, 2)}
                        </pre>
                    </div>
                `);
                return;
            }

            if (!resp.ok) {
                $("#resultTable").html(`
                    <div class="alert alert-danger">
                        <b>Error:</b> ${resp.error || 'Sin mensaje'}<br>
                        <pre style="white-space:pre-wrap;background:#111;color:#0f0;padding:10px;">
${JSON.stringify(resp, null, 2)}
                        </pre>
                    </div>
                `);
                return;
            }

            const s = resp.summary || {};
            let html = `
                <div class="alert alert-success">
                    <b>Listo.</b><br>
                    Total filas: ${s.total || 0} |
                    Insertados: ${s.inserted || 0} |
                    Existían: ${s.exists || 0} |
                    Actualizados: ${s.updated || 0} |
                    Errores: ${s.errors || 0}
                </div>
            `;

            const rows = resp.rows || [];
            if (rows.length) {
                html += `<table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>SKU</th>
                            <th>Estado</th>
                            <th>Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                `;

                rows.forEach(r => {
                    let cls = '';
                    if (r.status === 'ERROR') cls = 'table-danger';
                    else if (r.status === 'EXISTE') cls = 'table-warning';
                    else if (r.status === 'ACTUALIZADO') cls = 'table-info';
                    else if (r.status === 'INSERTADO') cls = 'table-success';

                    html += `<tr class="${cls}">
                        <td>${r.row || ''}</td>
                        <td>${(r.sku || '').toString()}</td>
                        <td>${r.status || ''}</td>
                        <td>${(r.message || '').toString()}</td>
                    </tr>`;
                });

                html += `</tbody></table>`;
            }

            $("#resultTable").html(html);
        },

        error: function(xhr, textStatus, errorThrown){
            console.log("AJAX ERROR:", textStatus, errorThrown);
            console.log("STATUS:", xhr.status);
            console.log("RESPONSE:", xhr.responseText);

            $("#resultTable").html(`
                <div class="alert alert-danger">
                    <b>AJAX ERROR</b><br>
                    Status: ${xhr.status}<br>
                    Tipo: ${textStatus}<br><br>
                    <pre style="white-space:pre-wrap;background:#111;color:#0f0;padding:10px;">${xhr.responseText}</pre>
                </div>
            `);
        }
    });
});
</script>

</body>
</html>
