<?php
/*
CRUD con SQL Server y PHP

================================
 */
$contraseña = "SAE123@";
$usuario = "USER_SAE";
$nombreBaseDeDatos = "SAE800EMPRESA02";
$rutaServidor = "SVR-SUMED";
try {
    $base_de_datos = new PDO("sqlsrv:server=$rutaServidor;database=$nombreBaseDeDatos", $usuario, $contraseña);
    $base_de_datos->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo "Ocurrió un error con la base de datos: " . $e->getMessage();
}