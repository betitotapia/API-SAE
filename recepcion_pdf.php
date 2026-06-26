<?php
date_default_timezone_set("America/Mexico_City");

require_once "includes/auth.php";
require_login();
require_once "includes/api.php";

$fInicio = $_GET['f_inicio'] ?? '';
$fFinal = $_GET['f_final'] ?? '';
$debug = isset($_GET['debug']) && $_GET['debug'] === '1';

if ($fInicio === '' || $fFinal === '') {
    http_response_code(400);
    echo 'Selecciona fecha de inicio y fecha final.';
    exit;
}

try {
    $api = new SAEApi();
    $recepcionesApi = $api->recepciones($fInicio, $fFinal);
    $recepciones = $recepcionesApi['data'] ?? [];
} catch (Throwable $e) {
    http_response_code(500);
    echo $debug ? 'Error API: ' . $e->getMessage() : 'Error al consultar recepciones.';
    exit;
}

ob_start();
?>
<!DOCTYPE html>
<html lang="">
<head>
    <meta charset="utf-8">
    <title>SUMED</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9px;
            color: #1f2933;
        }

        h1 {
            font-size: 16px;
            margin: 0 0 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1f5a89;
            color: #fff;
            font-size: 8px;
            padding: 5px;
            text-align: left;
        }

        td {
            border: 1px solid #d8e2ef;
            padding: 4px;
            vertical-align: top;
        }

        tr:nth-child(even) td {
            background: #f4f7fb;
        }
    </style>
</head>
<body>
    <h1>Reporte de recepciones de <?= htmlspecialchars($fInicio) ?> a <?= htmlspecialchars($fFinal) ?></h1>

    <table>
        <thead>
            <tr>
                <th>FECHA DE RECEPCION</th>
                <th>DOCUMENTO</th>
                <th>REFERENCIA PROVEEDOR</th>
                <th>PROVEEDOR</th>
                <th>SKU</th>
                <th>REFERENCIA</th>
                <th>DESCRIPCION</th>
                <th>RECIBIDAS</th>
                <th>ALMACEN</th>
                <th>OBSERVACIONES</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recepciones as $row): ?>
                <?php
                $fecha = $row['FECHA_DOC'] ?? '';
                $dateDoc = $fecha !== '' ? date_create($fecha) : false;
                $fechaTexto = $dateDoc ? date_format($dateDoc, 'd/m/Y') : $fecha;
                ?>
                <tr>
                    <td><?= htmlspecialchars($fechaTexto) ?></td>
                    <td><?= htmlspecialchars($row['CVE_DOC'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['SU_REFER'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['PROVEEDOR'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['CVE_ART'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['CVE_ALTER'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['DESCR'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['CANT'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['NUM_ALMA'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['OBSERVACIONES'] ?? 'SIN OBSERVACIONES') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
<?php
$html = ob_get_clean();

try {
    if (file_exists(__DIR__ . '/libreria/dompdf/autoload.inc.php')) {
        require_once __DIR__ . '/libreria/dompdf/autoload.inc.php';
    } elseif (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
    } else {
        throw new RuntimeException('No se encontro el autoload de Dompdf.');
    }

    if (!class_exists('\\Dompdf\\Dompdf')) {
        throw new RuntimeException('La clase Dompdf no esta disponible.');
    }

    $dompdf = new \Dompdf\Dompdf();
    $options = $dompdf->getOptions();
    $options->set([
        'isRemoteEnabled' => true,
        'isHtml5ParserEnabled' => true,
    ]);
    $dompdf->setOptions($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('legal', 'Landscape');
    $dompdf->render();
    $dompdf->stream("reporte_recepciones.pdf", ["Attachment" => false]);
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    echo $debug ? 'Error PDF: ' . $e->getMessage() : 'Error al generar PDF.';
    exit;
}
