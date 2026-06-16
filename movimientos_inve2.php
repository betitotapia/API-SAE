<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas por Tablas</title>
    <!-- Materialize CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h4>Registros</h4>
        <!-- Tabs -->
        <div class="row">
            <div class="col s12">
                <ul class="tabs">
                    <li class="tab col s4"><a href="#hoy" class="active">Hoy</a></li>
                    <li class="tab col s4"><a href="#quince">Últimos 15 días</a></li>
                    <li class="tab col s4"><a href="#mes">Último mes</a></li>
                </ul>
            </div>
        </div>

        <!-- Tab Contents -->
        <div id="hoy" class="col s12">
            <table class="striped" id="MyTable">
                <thead>
                    <tr>
                    <th>Documento</th>
                        <th>Clave articulo</th>
                        <th>Descripción</th>
                        <th>Concepto</th>
                        <th>Almacén</th>
                        <th>Fecha</th>
						<th>Cantidad</th>
						<th>Costo</th>
						<th>Acción</th>
                    </tr>
                </thead>
                <tbody id="tabla-hoy">
                    <!-- Datos cargados dinámicamente -->
                </tbody>
            </table>
        </div>

        <div id="quince" class="col s12">
            <table class="striped" id="MyTable">
                <thead>
                    <tr>
                    <th>Documento</th>
                        <th>Clave articulo</th>
                        <th>Descripción</th>
                        <th>Concepto</th>
                        <th>Almacén</th>
                        <th>Fecha</th>
						<th>Cantidad</th>
						<th>Costo</th>
						<th>Acción</th>
                    </tr>
                </thead>
                <tbody id="tabla-quince">
                    <!-- Datos cargados dinámicamente -->
                </tbody>
            </table>
        </div>

        <div id="mes" class="col s12">
            <table class="striped " id="MyTable">
                <thead>
                    <tr>
                    <th>Documento</th>
                        <th>Clave articulo</th>
                        <th>Descripción</th>
                        <th>Concepto</th>
                        <th>Almacén</th>
                        <th>Fecha</th>
						<th>Cantidad</th>
						<th>Costo</th>
						<th>Acción</th>
                    </tr>
                </thead>
                <tbody id="tabla-mes">
                    <!-- Datos cargados dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Materialize JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar Materialize Tabs
            const tabs = document.querySelector('.tabs');
            M.Tabs.init(tabs);

            // Cargar datos de la pestaña inicial (hoy)
            cargarDatos('hoy', 'hoy');

            // Manejar clics en las pestañas
            $('.tabs a').on('click', function() {
                const tabId = $(this).attr('href').substring(1);
                cargarDatos(tabId, tabId);
            });
        });

        function cargarDatos(tabId, consulta) {
            // Evitar recargas redundantes
            if ($(`#tabla-${tabId}`).data('loaded')) return;

            // Realizar la consulta AJAX
            $.ajax({
                url: './ajax/consulta_movimientos.php', // Archivo PHP que procesa la consulta
                method: 'GET',
                data: { filtro: consulta }, // Enviar filtro para diferenciar las consultas
                success: function(response) {
                    $(`#tabla-${tabId}`).html(response);
                    $(`#tabla-${tabId}`).data('loaded', true); // Marcar como cargado
                },
                error: function() {
                    alert('Error al cargar los datos.');
                }
            });
        }
    </script>
</body>
</html>
