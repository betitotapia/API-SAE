<?php
include_once "header.php";

?>
<body>
<?php include_once "navbar.php";?>
    <div class="container mt-5">
        <h2>verificar inventario</h2>
        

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
                url: 'process_comparar_inve.php', // Cambia por la ruta de tu script PHP
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    var result = JSON.parse(data);
                    var tableHtml = '<table class="table table-bordered"><thead><tr><th>REFERENCIA</th><th>LOTE</th><th>CADUCIDAD</th><th>CANTIDAD</th><th>CANT SAE</th><th>RESULTADO</th><th>Estado</th></tr></thead><tbody>';

                    result.forEach(function(item) {
                        var rowClass = (item.estado !== 'INSERTADO CORRECTAMENTE') ? 'table-danger' : '';
                        if(item.cantidad_sae < item.cantidad){
                            $resultado='diferencia menor en sae'
                        }
                        else if (item.cantidad_sae == item.cantidad){
                            $resultado='sin diferencia'
                        }
                        else{
                            $resultado='diferencia mayor en sae'
                        }
                        tableHtml += `<tr class="${rowClass}"><td>${item.sku}</td><td>${item.lote}</td><td>${item.caducidad}</td><td>${item.cantidad}</td><td>${item.cantidad_sae}</td><td>${$resultado}</td><td>${item.estado}</td></tr>`;
                    });

                    tableHtml += '</tbody></table>';
                    $("#resultTable").html(tableHtml);
                }
            });
        });
    </script>
</body>
</html>
