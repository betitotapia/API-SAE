<?php

function env_api()
{
    static $env = null;

    if ($env === null) {
        $file = __DIR__ . '/.env';

        if (!file_exists($file)) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Archivo .env no encontrado']);
            exit;
        }

        $env = parse_ini_file($file);
    }

    return $env;
}

function db()
{
    static $pdo = null;

    if ($pdo === null) {
        $env = env_api();

        $server = $env['DB_SERVER'];
        $database = $env['DB_NAME'];
        $user = $env['DB_USER'];
        $password = $env['DB_PASS'];

        try {
            $pdo = new PDO(
                "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=true",
                $user,
                $password
            );

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'ok' => false,
                'error' => 'Error de conexión a SQL Server',
                'detalle' => $e->getMessage()
            ]);
            exit;
        }
    }

    return $pdo;
}