<?php
require_once __DIR__ . '/auth_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function auth_is_configured()
{
    return auth_config_value('host') !== '' && auth_config_value('name') !== '' && auth_config_value('user') !== '';
}

function auth_config_value($key)
{
    $map = array(
        'host' => array('AUTH_DB_HOST', 'DB_HOST'),
        'name' => array('AUTH_DB_NAME', 'DB_NAME'),
        'user' => array('AUTH_DB_USER', 'DB_USER'),
        'pass' => array('AUTH_DB_PASS', 'DB_PASS'),
        'charset' => array('AUTH_DB_CHARSET', 'DB_CHARSET'),
    );

    if (!isset($map[$key])) {
        return '';
    }

    foreach ($map[$key] as $constant) {
        if (defined($constant)) {
            return (string) constant($constant);
        }
    }

    return $key === 'charset' ? 'utf8mb4' : '';
}

function auth_db()
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!auth_is_configured()) {
        throw new RuntimeException('Falta configurar la conexion de usuarios.');
    }

    $dsn = 'mysql:host=' . auth_config_value('host') . ';dbname=' . auth_config_value('name') . ';charset=' . auth_config_value('charset');
    $pdo = new PDO($dsn, auth_config_value('user'), auth_config_value('pass'), array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ));

    return $pdo;
}

function auth_user()
{
    return isset($_SESSION['auth_user']) && is_array($_SESSION['auth_user'])
        ? $_SESSION['auth_user']
        : null;
}

function auth_check()
{
    return auth_user() !== null;
}

function auth_is_admin()
{
    $user = auth_user();
    return $user && isset($user['is_admin']) && (int) $user['is_admin'] === 1;
}

function auth_login($identifier, $password)
{
    $identifier = trim((string) $identifier);
    $password = (string) $password;

    if ($identifier === '' || $password === '') {
        return array('ok' => false, 'message' => 'Ingresa usuario/correo y contrasena.');
    }

    $sql = "SELECT user_id, nombre, user_name, user_email, user_password_hash, is_admin, status, almacen
            FROM users
            WHERE user_name = :user_name OR user_email = :user_email
            LIMIT 1";

    $stmt = auth_db()->prepare($sql);
    $stmt->execute(array(
        ':user_name' => $identifier,
        ':user_email' => $identifier,
    ));
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['user_password_hash'])) {
        return array('ok' => false, 'message' => 'Usuario o contrasena incorrectos.');
    }

    if ((int) $user['status'] !== 1) {
        return array('ok' => false, 'message' => 'El usuario se encuentra inactivo.');
    }

    session_regenerate_id(true);
    $_SESSION['auth_user'] = array(
        'id' => (int) $user['user_id'],
        'nombre' => $user['nombre'],
        'user_name' => $user['user_name'],
        'email' => $user['user_email'],
        'is_admin' => (int) $user['is_admin'],
        'almacen' => (int) $user['almacen'],
    );

    return array('ok' => true, 'message' => 'Sesion iniciada.');
}

function auth_logout()
{
    $_SESSION = array();

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function auth_app_base()
{
    if (defined('AUTH_APP_BASE') && trim(AUTH_APP_BASE) !== '') {
        return rtrim(AUTH_APP_BASE, '/') . '/';
    }

    $script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
    $dir = trim(dirname($script), '/');

    if ($dir === '' || $dir === '.') {
        return '/';
    }

    $parts = explode('/', $dir);
    $last = strtolower(end($parts));
    $subdirs = array('ajax', 'reportes', 'includes', 'finanzas', 'ti');

    if (in_array($last, $subdirs, true)) {
        array_pop($parts);
    }

    return '/' . implode('/', $parts) . '/';
}

function require_login()
{
    if (auth_check()) {
        return;
    }

    $current = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : 'index.php';
    header('Location: ' . auth_app_base() . 'login.php?next=' . urlencode($current));
    exit;
}

function require_admin()
{
    require_login();

    if (auth_is_admin()) {
        return;
    }

    http_response_code(403);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Acceso denegado</title></head><body>';
    echo '<h1>Acceso denegado</h1>';
    echo '<p>No tienes permisos para acceder a esta seccion.</p>';
    echo '<p><a href="' . htmlspecialchars(auth_app_base() . 'index.php', ENT_QUOTES, 'UTF-8') . '">Volver al inicio</a></p>';
    echo '</body></html>';
    exit;
}
