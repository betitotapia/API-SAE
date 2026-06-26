<?php
require_once __DIR__ . "/../includes/auth.php";
require_login();
require_once __DIR__ . "/../includes/api.php";

$cveArt = trim($_GET['id'] ?? '');

if ($cveArt === '') {
    http_response_code(400);
    echo '<div class="red-text">Falta la referencia del producto.</div>';
    exit;
}

try {
    $api = new SAEApi();
    $response = $api->lotesDetalle($cveArt);
    $lotes = $response['data'] ?? [];
} catch (Throwable $e) {
    http_response_code(500);
    echo '<div class="red-text">Error al consultar lotes en API SAE.</div>';
    exit;
}
?>

<div>
    <h4>Lotes disponibles para: <?= htmlspecialchars($cveArt) ?></h4>

    <?php if (empty($lotes)): ?>
        <p class="grey-text text-darken-1">No se encontraron lotes para este producto.</p>
    <?php else: ?>
        <table class="striped responsive-card-table">
            <thead>
                <tr>
                    <th>REFERENCIA</th>
                    <th>LOTE</th>
                    <th>ALMACEN</th>
                    <th>CADUCIDAD</th>
                    <th>CANTIDAD</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lotes as $lote): ?>
                    <?php
                    $caducidad = $lote['caducidad'] ?? '';
                    $fecha = $caducidad ? date("d/m/Y", strtotime($caducidad)) : '';
                    ?>
                    <tr data-card-title="<?= htmlspecialchars($lote['LOTE'] ?? '') ?>" data-card-subtitle="<?= htmlspecialchars($lote['CVE_ART'] ?? $cveArt) ?>">
                        <td class="mobile-card-hide" data-label="Referencia"><?= htmlspecialchars($lote['CVE_ART'] ?? '') ?></td>
                        <td class="mobile-card-hide" data-label="Lote"><?= htmlspecialchars($lote['LOTE'] ?? '') ?></td>
                        <td data-label="Almacen"><?= htmlspecialchars($lote['CVE_ALM'] ?? '') ?></td>
                        <td data-label="Caducidad"><?= htmlspecialchars($fecha) ?></td>
                        <td data-label="Cantidad"><?= htmlspecialchars($lote['CANTIDAD'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
