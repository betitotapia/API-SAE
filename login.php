<?php
require_once __DIR__ . '/includes/auth.php';

if (auth_check()) {
    header('Location: index.php');
    exit;
}

$error = '';
$debug = isset($_GET['debug']) && $_GET['debug'] === '1';
$next = isset($_GET['next']) ? $_GET['next'] : 'index.php';

function login_safe_next($value)
{
    $value = trim((string) $value);

    if ($value === '' || preg_match('/^([a-z][a-z0-9+\-.]*:)?\/\//i', $value)) {
        return 'index.php';
    }

    return str_replace(array("\r", "\n"), '', $value);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $next = login_safe_next(isset($_POST['next']) ? $_POST['next'] : 'index.php');

    try {
        $result = auth_login(isset($_POST['usuario']) ? $_POST['usuario'] : '', isset($_POST['password']) ? $_POST['password'] : '');
        if ($result['ok']) {
            header('Location: ' . $next);
            exit;
        }
        $error = $result['message'];
    } catch (Throwable $e) {
        error_log('Login auth error: ' . $e->getMessage());
        $error = $debug
            ? 'Error conexion usuarios: ' . $e->getMessage()
            : 'No fue posible conectar con la base de usuarios. Revisa includes/auth_config.php.';
    }
}

$next = login_safe_next($next);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SUMED</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css?v=20260624-login-scoped">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-card">
            <div class="login-brand">
                <img src="assets/img/logo.png" alt="SUMED">
                <div>
                    <h1>SUMED</h1>
                    <p>Consulta SAE</p>
                </div>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="on">
                <input type="hidden" name="next" value="<?php echo htmlspecialchars($next, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="mb-3">
                    <label class="form-label" for="usuario">Usuario o correo</label>
                    <input class="form-control" type="text" id="usuario" name="usuario" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="password">Contrasena</label>
                    <input class="form-control" type="password" id="password" name="password" required>
                </div>

                <button class="btn login-button w-100" type="submit">Entrar</button>
            </form>
        </section>
    </main>
</body>
</html>
