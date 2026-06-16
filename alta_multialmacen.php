<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar SKU y Referencias desde CSV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-danger {
            background-color: #f8d7da;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Subir archivo para altas masivas en multialmacen</h2>
        <a href="ALTAS_MULTI_SAE.csv">Descargar archivo muestra</a>

        <form id="uploadForm" enctype="multipart/form-data">
            <div class="mb-3">
                <input type="file" name="csv_file" id="csvFile" class="form-control" accept=".csv" required>
            </div>
            <button type="submit" class="btn btn-primary">Subir y Verificar</button>
        </form>
        <div id="resultTable" class="mt-5"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $("#uploadForm").on("submit", function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            $.ajax({
                url: 'process_multi.php', // Cambia por la ruta de tu script PHP
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    var result = JSON.parse(data);
                    var tableHtml = '<table class="table table-bordered"><thead><tr><th>SKU</th><th>Estado</th><th>Almacen</th></tr></thead><tbody>';

                    result.forEach(function(item) {
                        var rowClass = (item.estado !== 'INSERTADO CORRECTAMENTE') ? 'table-danger' : '';
                        tableHtml += `<tr class="${rowClass}"><td>${item.sku}</td><td>${item.estado}</td><td>${item.almacen}</td></tr>`;
                    });

                    tableHtml += '</tbody></table>';
                    $("#resultTable").html(tableHtml);
                }
            });
        });
    </script>
</body>
</html>
