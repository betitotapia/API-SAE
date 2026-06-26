<?php
require_once "includes/auth.php";
require_admin();
include_once "header.php";
?>
<body>
<?php include_once "navbar.php";?>

<div class="container mt-5">
    <h2>Subir archivo CSV para alta de productos masiva</h2>
    <a href="ALTAS_SAE.csv">Descargar archivo muestra</a>

    <form id="uploadForm" enctype="multipart/form-data">
        <div class="mb-3">
            <input type="file" name="csv_file" id="csvFile" class="form-control" accept=".csv" required>
        </div>

        <!-- ✅ Toggle Simulación / Producción -->
        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" role="switch" id="modeSwitch" checked>
            <label class="form-check-label" for="modeSwitch">
                Modo: <span id="modeLabel" class="fw-bold">SIMULACIÓN (no guarda)</span>
            </label>
            <div class="form-text">
                Simulación = valida y prueba, pero hace ROLLBACK. Producción = guarda (COMMIT).
            </div>
        </div>

        <button type="submit" class="btn btn-primary" id="btnSubmit">Subir y Procesar</button>
    </form>

    <div id="summary" class="mt-4"></div>
    <div id="resultTable" class="mt-3"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function updateModeLabel(){
        const isSim = $("#modeSwitch").is(":checked");
        $("#modeLabel").text(isSim ? "SIMULACIÓN (no guarda)" : "PRODUCCIÓN (guarda)");
        $("#btnSubmit").text(isSim ? "Subir y Simular" : "Subir y Guardar");
    }

    $("#modeSwitch").on("change", updateModeLabel);
    updateModeLabel();

    $("#uploadForm").on("submit", function(e) {
        e.preventDefault();

        const isSim = $("#modeSwitch").is(":checked");
        const formData = new FormData(this);
        formData.append("mode", isSim ? "sim" : "real");

        $("#summary").html("");
        $("#resultTable").html("");

        $.ajax({
            url: "process_altas.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(res) {

                // Resumen
                const badge = (res.modo === "SIMULACION")
                    ? '<span class="badge bg-warning text-dark">SIMULACIÓN</span>'
                    : '<span class="badge bg-success">PRODUCCIÓN</span>';

                $("#summary").html(`
                    <div class="alert alert-info">
                        ${badge}
                        <div class="mt-2"><b>${res.mensaje}</b></div>
                        <div class="mt-1">
                            Leídas: <b>${res.total_leidas}</b> |
                            Procesadas OK: <b>${res.total_ok}</b> |
                            Errores: <b>${res.total_errores}</b>
                        </div>
                    </div>
                `);

                // Tabla
                let tableHtml = `
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Línea</th>
                                <th>SKU</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                res.detalle.forEach(function(item) {
                    const rowClass = (item.estado && item.estado.startsWith("ERROR"))
                        ? "table-danger"
                        : (res.modo === "SIMULACION" ? "table-warning" : "table-success");

                    tableHtml += `
                        <tr class="${rowClass}">
                            <td>${item.linea ?? ""}</td>
                            <td>${item.sku ?? ""}</td>
                            <td>${item.estado ?? ""}</td>
                        </tr>
                    `;
                });

                tableHtml += "</tbody></table>";
                $("#resultTable").html(tableHtml);
            },
            error: function(xhr) {
                let msg = "Error desconocido";
                try { msg = xhr.responseJSON?.error || xhr.responseJSON?.mensaje || xhr.responseText; } catch(e){}
                $("#summary").html(`<div class="alert alert-danger"><b>Error:</b> ${msg}</div>`);
            }
        });
    });
</script>
</body>
</html>
