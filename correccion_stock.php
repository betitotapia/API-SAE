<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Archivo Excel</title>
</head>
<body>
    <h2>Subir archivo Excel para actualizar existencias</h2>
    <form action="process_correxion.php" method="post" enctype="multipart/form-data">
        <label for="file">Selecciona un archivo :</label>
        <input type="file" name="file" id="file" accept=".csv" required>
        <br><br>
        <button type="submit">Subir y Procesar</button>
    </form>
</body>
</html>
