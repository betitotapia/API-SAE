<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Archivo CSV</title>
</head>
<body>
    <h2>Subir archivo CSV para actualizar existencias</h2>
    <form id="uploadForm" enctype="multipart/form-data">
        <label for="file">Selecciona un archivo CSV:</label>
        <input type="file" name="file" id="file" accept=".csv" required>
        <br><br>
        <button type="button" onclick="submitForm()">Subir y Procesar</button>
    </form>

    <h3>Resultado de la actualización:</h3>
    <table border="1" id="resultTable">
        <thead>
            <tr>
                <th>CVE_ART</th>
                <th>CANTIDAD SUMADA</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <script>
        function submitForm() {
            const formData = new FormData(document.getElementById("uploadForm"));
            fetch("upload_lotes.php", {
                method: "POST",
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                const tableBody = document.getElementById("resultTable").querySelector("tbody");
                tableBody.innerHTML = ""; // Limpiar tabla

                data.forEach(row => {
                    const tr = document.createElement("tr");
                    tr.innerHTML = `<td>${row.CVE_ART}</td><td>${row.CANTIDAD_SUMADA}</td><td>${row.Status}</td>`;
                    tableBody.appendChild(tr);
                });
            })
            .catch(error => {
                console.error("Error:", error);
            });
        }
    </script>
</body>
</html>
