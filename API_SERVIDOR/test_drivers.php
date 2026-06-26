<?php
header('Content-Type: application/json');

echo json_encode([
    'pdo_sqlsrv' => extension_loaded('pdo_sqlsrv'),
    'sqlsrv' => extension_loaded('sqlsrv'),
]);
