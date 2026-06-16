<?php
set_time_limit(1500);
$contraseña = "SAE123@";
$usuario = "USER_SAE";
//$nombreBaseDeDatos = "SAE800EMPRESA01";
$nombreBaseDeDatos = "SAE800EMPRESA02";
# Puede ser 127.0.0.1 o el nombre de tu equipo; o la IP de un servidor remoto
$rutaServidor = "SVR-SUMED";


try {
    $pdo = new PDO("sqlsrv:server=$rutaServidor;database=$nombreBaseDeDatos", $usuario, $contraseña);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_FILES['csv_file'])) {
        $file = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($file, 'r');
        $result = [];

        if ($handle !== false) {
            // Leer cada línea del archivo CSV
            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                $sku = $data[0]; // SKU en la primera columna
                $lote=$data[1];
                $caducidad=$data[2];
                $almacen=$data[3];
               
                // Caducidad en la segunda columna
                
                // Verificar si el SKU existe en la tabla inve01
                $stmt = $pdo->prepare("SELECT CVE_ART, LOTE, CVE_ALM, FCHCADUC FROM LTPD02 WHERE CVE_ART = :sku AND LOTE = :lote AND CVE_ALM = :almacen");
                $stmt->execute(['sku' => $sku,'lote'=>$lote, 'almacen'=>$almacen]);
                $skuExist = $stmt->fetch();
               
               //$caducidad=$skuExist['FCHCADUC'];
             
                if ($skuExist) {
                    $estado = "YA EXISTE";
                } else {

                         $estado = "el lote no existe";
                 
                }

                // Agregar resultado al array
                $result[] = [
                    'sku' => $sku,
                    'lote'=>$lote,
                    'caducidad' => $caducidad,
                    'almacen'=>$almacen,
                    'estado' => $estado
                ];
            }
            fclose($handle);
        }

        // Mostrar resultados
        echo json_encode($result);
    }
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
