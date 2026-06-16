<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar CSV y Consultar SQL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center">Subir Archivo CSV</h1>
    <form action="process_excel_lotes.php" method="post" enctype="multipart/form-data" class="mt-4">
        <div class="mb-3">
            <label for="file" class="form-label">Seleccione un archivo CSV:</label>
            <input type="file" name="file" id="file" class="form-control" accept=".csv" required>
        </div>
        <button type="submit" class="btn btn-primary">Subir y Procesar</button>
    </form>

    <?php if (isset($results) && count($results) > 0) : ?>
        <h2 class="mt-5">Resultados</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>CVE_ART</th>
                    <th>LOTE</th>
                    <th>CANTIDAD</th>
                    <th>REG_LTPD</th>
                    <th>FCHCAD</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row) : ?>
                    <tr>
                        <td><?= htmlspecialchars($row['CVE_ART']) ?></td>
                        <td><?= htmlspecialchars($row['LOTE']) ?></td>
                        <td><?= htmlspecialchars($row['CANTIDAD']) ?></td>
                        <td><?= htmlspecialchars($row['REG_LTPD']) ?></td>
                        <td><?= htmlspecialchars($row['FCHCAD']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif (isset($results)) : ?>
        <p class="mt-5 text-danger">No se encontraron coincidencias.</p>
    <?php endif; ?>
</div>
</body>
</html>