<?php
include_once "includes/header.php";
?>

<style>
    .btn-pdf {
        background-color: #cb1031;
    }

    .btn-search {
        background-color: #723175;
    }
</style>

<body>
<?php include_once "includes/navbar.php"; ?>

<div class="container-fluid">
<div class="panel panel-info info-tab">
    <div class="panel-heading">
        <div class="col-row">
            <h1>RECEPCIONES</h1>

            <br>

            <form id="busqueda">
                <div class="form-row" id="esconder">
                    <label for="f_inicio" class="col-md-2 control-label">Fecha de Inicio</label>
                    <div class="col-md-2">
                        <input type="date" id="f_inicio" name="f_inicio" required>
                    </div>

                    <label for="f_final" class="col-md-2 control-label">Fecha Final</label>
                    <div class="col-md-2">
                        <input type="date" id="f_final" name="f_final" required>
                    </div>

                    <div class="btn-toolbar" role="toolbar">
                        <div class="btn-group">
                            <button class="btn btn-info btn-search" type="submit">Buscar</button>
                            <button id="descarga" type="button" onclick="descargar()" class="btn btn-success btn-pdf" style="display:inline;">PDF</button>
                            <button id="descarga_excel" type="button" onclick="descargar_excel()" class="btn btn-danger" style="display:inline;">Excel</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div id="resultados"></div>
    </div>
</div>
</div>

<script>
$("#busqueda").submit(function(event) {
    var parametros = $(this).serialize();

    $.ajax({
        type: "POST",
        url: "./ajax/buscar_recepcion.php",
        data: parametros,
        beforeSend: function() {
            $("#resultados").html("Mensaje: Cargando...");
        },
        success: function(datos) {
            $("#resultados").html(datos);
        },
        error: function() {
            $("#resultados").html('<div class="red-text">Error al consultar recepciones.</div>');
        }
    });

    event.preventDefault();
});

function descargar() {
    var fInicio = document.getElementById('f_inicio').value;
    var fFinal = document.getElementById('f_final').value;

    if (!fInicio || !fFinal) {
        alert('Selecciona fecha de inicio y fecha final.');
        return;
    }

    location.href = "recepcion_pdf.php?f_inicio=" + encodeURIComponent(fInicio) + "&f_final=" + encodeURIComponent(fFinal);
}

function descargar_excel() {
    var fInicio = document.getElementById('f_inicio').value;
    var fFinal = document.getElementById('f_final').value;

    if (!fInicio || !fFinal) {
        alert('Selecciona fecha de inicio y fecha final.');
        return;
    }

    location.href = "recepcion_excel.php?f_inicio=" + encodeURIComponent(fInicio) + "&f_final=" + encodeURIComponent(fFinal);
}
</script>
</body>
</html>
