<?php
include_once "includes/header.php";
?>

<body>

<?php include_once "includes/navbar.php"; ?>

<div class="container-fluid">
<div class="row">

<?php include "modal/modal_consulta_lotes.php"; ?>

    <div class="col-12">
        <h1>CATÁLOGO DE PRODUCTOS</h1>

        <a href="./excel_reporte.php" class="btn small green z-depth-2" target="_blank">
            Descargar Reporte Productos
        </a>

        <br><br>

        <div class="row">
            <div class="input-field col s12 m8 l6">
                <input id="buscar_producto" type="text" autocomplete="off">
                <label for="buscar_producto">Buscar por referencia o descripción</label>
            </div>
        </div>

        <div id="estado_busqueda" class="grey-text text-darken-1">
            Escribe al menos 2 caracteres para buscar productos.
        </div>

        <br>

        <div class="table-responsive">
            <table class="display responsive-card-table" id="myTable">
                <thead class="thead-dark">
                    <tr>
                        <th>REFERENCIA</th>
                        <th>DESCRIPCIÓN</th>
                        <th>EXIST</th>
                        <th>PENDIENTES X RECIBIR</th>
                        <th>ORDEN DE COMPRA</th>
                        <th>PROVEEDOR</th>
                        <th>LOTES</th>
                    </tr>
                </thead>

                <tbody id="productos_resultados"></tbody>

            </table>
        </div>
    </div>

</div>
</div>

<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

<script>
if ($.fn.sideNav) {
    $(".button-collapse").sideNav();
} else if ($.fn.sidenav) {
    $(".button-collapse, .sidenav-trigger").sidenav();
}

$('.modal').modal({
    dismissible: true,
    opacity: 0.5,
    inDuration: 300,
    outDuration: 200,
    startingTop: '2%',
    endingTop: '10%',
});

var productosResultados = document.querySelector("#productos_resultados");
var buscarProducto = document.querySelector("#buscar_producto");
var estadoBusqueda = document.querySelector("#estado_busqueda");
var buscarTimer = null;
var ultimaBusqueda = "";

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function(char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}

function renderProductos(productos) {
    if (!productos.length) {
        productosResultados.innerHTML = '';
        estadoBusqueda.textContent = 'No se encontraron productos.';
        return;
    }

    productosResultados.innerHTML = productos.map(function(producto) {
        var rawCveArt = String(producto.CVE_ART ?? '');
        var cveArt = escapeHtml(rawCveArt);
        var cveArtJs = rawCveArt.replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/\r?\n/g, ' ');

        return '<tr data-card-title="' + cveArt + '" data-card-subtitle="' + escapeHtml(producto.DESCR) + '">' +
            '<td class="mobile-card-hide" data-label="Referencia">' + cveArt + '</td>' +
            '<td class="mobile-card-hide" data-label="Descripcion">' + escapeHtml(producto.DESCR) + '</td>' +
            '<td data-label="Existencia">' + escapeHtml(producto.EXIST) + '</td>' +
            '<td data-label="Pendientes">' + escapeHtml(producto.TOTAL_PXR || '0') + '</td>' +
            '<td data-label="Orden compra">' + (producto.ORDENES_COMPRA || '') + '</td>' +
            '<td data-label="Proveedor">' + escapeHtml(producto.PROVEEDORES) + '</td>' +
            '<td data-label="Lotes">' +
                '<button data-target="modal_lotes" class="btn modal-trigger" onclick="load(\'' + cveArtJs + '\')">Ver Lotes</button>' +
            '</td>' +
        '</tr>';
    }).join('');

    estadoBusqueda.textContent = productos.length + ' producto(s) encontrados. Se muestran máximo 100 resultados.';
}

function buscarProductos(q) {
    ultimaBusqueda = q;
    estadoBusqueda.textContent = 'Buscando...';

    fetch('./ajax/buscar_productos.php?q=' + encodeURIComponent(q))
        .then(function(response) {
            return response.text().then(function(text) {
                var data = null;

                try {
                    data = JSON.parse(text);
                } catch (e) {
                    throw new Error('Respuesta no JSON: ' + text.replace(/\s+/g, ' ').substring(0, 180));
                }

                if (!response.ok) {
                    throw new Error(data.debug || data.error || ('Error HTTP ' + response.status));
                }

                return data;
            });
        })
        .then(function(data) {
            if (q !== ultimaBusqueda) {
                return;
            }

            renderProductos(data.productos || []);
        })
        .catch(function(error) {
            productosResultados.innerHTML = '';
            estadoBusqueda.textContent = 'Error al buscar productos: ' + error.message;
        });
}

buscarProducto.addEventListener('input', function() {
    var q = buscarProducto.value.trim();
    clearTimeout(buscarTimer);

    if (q.length < 2) {
        productosResultados.innerHTML = '';
        estadoBusqueda.textContent = 'Escribe al menos 2 caracteres para buscar productos.';
        return;
    }

    buscarTimer = setTimeout(function() {
        buscarProductos(q);
    }, 350);
});

function load(id){
    $("#loader").fadeIn('slow');

    $.ajax({
        url: './ajax/buscar_lotes_detalle.php?action=ajax&id=' + encodeURIComponent(id),
        beforeSend: function(){
            $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
        },
        success: function(data){
            $(".outer_div").html(data).fadeIn('slow');
            $('#loader').html('');
        },
        error: function(){
            $(".outer_div").html('<div class="red-text">Error al consultar lotes.</div>');
            $('#loader').html('');
        }
    });
}
</script>

</body>
</html>
