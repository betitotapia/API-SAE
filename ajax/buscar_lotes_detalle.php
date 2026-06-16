<?php
include_once "../conexion.php";

if (isset($_GET['id'])) {
    $cve_art = $_GET['id'];

    $sql = "SELECT CVE_ART, LOTE, CVE_ALM, FCHCADUC AS caducidad, CANTIDAD 
            FROM [SAE800EMPRESA02].[dbo].[LTPD02] 
            WHERE CVE_ART = ? ORDER BY CVE_ALM ASC";
    $stmt = $base_de_datos->prepare($sql);
    $stmt->execute([$cve_art]);
    $lotes = $stmt->fetchAll(PDO::FETCH_OBJ);
    ?>

    <div class="modal-content">
        <h4>Lotes disponibles para: <?php echo htmlspecialchars($cve_art); ?></h4>
        <table class="striped">
            <thead>
                <tr>
                    <th>REFERENCIA</th>
                    <th>LOTE</th>
                    <th>ALMACÉN</th>
                    <th>CADUCIDAD</th>
                    <th>CANTIDAD</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lotes as $lote): ?>
                    <tr>
                        <td><?php echo $lote->CVE_ART; ?></td>
                        <td><?php echo $lote->LOTE; ?></td>
                        <td><?php echo $lote->CVE_ALM; ?></td>
                        <td><?php echo date("d/m/Y", strtotime($lote->caducidad)); ?></td>
                        <td><?php echo $lote->CANTIDAD; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php
}
?>
