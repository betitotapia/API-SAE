<?php
// Configuración de SQL Server
$serverSQL = "SVR-SUMED";
$databaseSQL = "SAE800EMPRESA01";
$userSQL = "USER_SAE";
$passwordSQL = "SAE123@";

// Configuración de MySQL
$serverMySQL = "162.241.61.215";
$databaseMySQL = "mimexiko_ventas";
$userMySQL = "mimexiko_sumed";
$passwordMySQL = "Sumed.2023";

try {
    // Conectar a SQL Server
    $connSQL = new PDO("sqlsrv:Server=$serverSQL;Database=$databaseSQL", $userSQL, $passwordSQL);
    $connSQL->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Conectar a MySQL
    $connMySQL = new PDO("mysql:host=$serverMySQL;dbname=$databaseMySQL", $userMySQL, $passwordMySQL);
    $connMySQL->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obtener la última fecha en MySQL
    $queryMySQL = "SELECT IFNULL(MAX(fecha_actualizacion), '2000-01-01') AS ultima_fecha FROM products";
    $stmtMySQL = $connMySQL->query($queryMySQL);
    $ultimaFechaMySQL = $stmtMySQL->fetch(PDO::FETCH_ASSOC)['ultima_fecha'];
    echo "<script>console.log('".$ultimaFechaMySQL."')</script>";
    
    // Obtener los datos nuevos desde SQL Server
    $querySQL = "SELECT CVE_ART, DESCR, EXIST, CAST(VERSION_SINC AS DATETIME) 
                    FROM [SAE800EMPRESA01].[dbo].[INVE01] 
                    WHERE ISDATE(VERSION_SINC) = 1 AND CAST(VERSION_SINC AS DATETIME) > ?";
    $stmtSQL = $connSQL->prepare($querySQL);
    $stmtSQL->execute([$ultimaFechaMySQL]);
    $datos = $stmtSQL->fetchAll(PDO::FETCH_ASSOC);
  
    $status = "A"; // Estatus fijo para cada inserción

    // Insertar o actualizar en MySQL
    foreach ($datos as $row) {
        // $queryMySQL = "INSERT INTO products (referencia, descripcion, existencias, estatus, fecha_actualizacion)
        //                VALUES (:referencia, :descripcion, :existencias, :estatus, :fecha_actualizacion)
        //                ON DUPLICATE KEY UPDATE 
        //                descripcion = VALUES(descripcion), 
        //                existencias = VALUES(existencias), 
        //                estatus = VALUES(estatus), 
        //                fecha_actualizacion = VALUES(fecha_actualizacion)";

        // $stmtMySQL = $connMySQL->prepare($queryMySQL);
        // $stmtMySQL->execute([
        //     ':referencia' => $row['CVE_ART'],
        //     ':descripcion' => $row['DESCR'],
        //     ':existencias' => $row['EXIST'],
        //     ':estatus' => $status,
        //     ':fecha_actualizacion' => $row['VERSION_SINC']
        // ]);
    }

    echo "Sincronización completada.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Cerrar conexiones
$connSQL = null;
$connMySQL = null;
?>

