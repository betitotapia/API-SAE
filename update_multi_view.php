<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Archivo CSV</title>
</head>
<body>

<h2>Subir Archivo CSV</h2>

<form action="procesar_csv.php" method="post" enctype="multipart/form-data">
    <label for="archivo_csv">Selecciona un archivo CSV:</label><br>
    <input type="file" name="archivo_csv" id="archivo_csv"><br><br>
    <input type="submit" value="Subir Archivo" name="submit">
</form>

</body>
</html>
