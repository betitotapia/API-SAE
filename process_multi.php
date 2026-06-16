<?php
set_time_limit(1500);
$contraseña = "SAE123@";
$usuario = "USER_SAE";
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
                $sku = preg_replace('/\s+/', '', $data[0]);
                $almacen = preg_replace('/\s+/', '', $data[1]);
               

                // Verificar si el SKU existe en la tabla inve01
                $stmt = $pdo->prepare("SELECT CVE_ART, CVE_ALM FROM MULT02 WHERE CVE_ART = :sku AND CVE_ALM = :almacen");
                $stmt->execute(['sku' => $sku, 'almacen' => $almacen]);
                $skuExist = $stmt->fetch();

                if ($skuExist) {
                    $estado = "YA EXISTE";
                } else {

                    // Insertar en Multi
                    $insertMult01 = $pdo->prepare("INSERT INTO MULT02 (CVE_ART, CVE_ALM, STATUS,CTRL_ALM, EXIST) VALUES (:sku, :almacen, :STATUS, :CTRL_ALM,:EXIST )");

                    $insertMult01->execute(['sku' => $sku,'almacen' => $almacen, 'STATUS' => 'A', 'CTRL_ALM' => '', 'EXIST' =>0]);

                     $estado="INSERTADO CORRECTAMENTE";   
                    $longitud= strlen($sku) ; 
                }
                $result[] = [
                    'sku' => $sku,
                    'estado' => $estado,
                    'almacen' => $almacen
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
