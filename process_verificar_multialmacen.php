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
                $almacen=$data[1];
                
                
                // Verificar si el SKU existe en la tabla inve01
                $stmt = $pdo->prepare("SELECT CVE_ART, CVE_ALM FROM MULT02 WHERE CVE_ART = :sku AND CVE_ALM = :almacen");
                $stmt->execute(['sku' => $sku, 'almacen'=>$almacen]);
                $skuExist = $stmt->fetch();

                if ($skuExist) {
                    $estado = "YA EXISTE";
                } else {

                    

                    // // Si no existe, verificar en la tabla CVES_ALTER01
                    // $stmt = $pdo->prepare("SELECT CVE_ALTER FROM CVES_ALTER01 WHERE CVE_ALTER = :referencia");
                    // $stmt->execute(['referencia' => $referencia]);
                    // $referenciaExist = $stmt->fetch();

                    // if (!$referenciaExist) {
                    //     // Insertar en CVES_ALTER01
                    //     $insertAlter = $pdo->prepare("INSERT INTO CVES_ALTER01 (CVE_ART, CVE_ALTER,TIPO) VALUES (:sku, :referencia,'N')");
                    //     $insertAlter->execute(['sku' => $sku, 'referencia' => $referencia]);

                    

                         $estado = "el producto no esta agregado a multialmacen";
                    // } else {
                    //     $estado = "REFERENCIA YA EXISTE";
                    // }
                }

                // Agregar resultado al array
                $result[] = [
                    'sku' => $sku,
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
