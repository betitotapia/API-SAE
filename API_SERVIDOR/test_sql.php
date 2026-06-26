<?php

header('Content-Type: application/json');

$server = "localhost";
$database = "SAE100EMPRESA02";
$user = "sa";
$password = "SukeSQ98.";


$pdo = new PDO(
    "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=true",
    $user,
    $password
);

$sql = "
SELECT TABLE_NAME
FROM INFORMATION_SCHEMA.TABLES
ORDER BY TABLE_NAME
";

$stmt = $pdo->query($sql);

echo json_encode(
    $stmt->fetchAll(PDO::FETCH_ASSOC),
    JSON_PRETTY_PRINT
);