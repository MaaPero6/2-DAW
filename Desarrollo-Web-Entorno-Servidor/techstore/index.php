<?php
/**
 * index.php — Pantalla de acceso.
 * El formulario se procesa en este mismo fichero comprobando el método POST.
 */
error_reporting(E_ALL);
session_start();

require_once 'includes/datos.php';

$error = false;

// Recordamos el último usuario con una cookie para rellenar el campo.
$usuarioPrevio = htmlspecialchars($_COOKIE['ultimo_usuario'] ?? '', ENT_QUOTES, 'UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nunca se lee $_POST directamente: se filtra con filter_input().
    $usuario = filter_input(INPUT_POST, 'usuario', FILTER_DEFAULT);
    $clave   = filter_input(INPUT_POST, 'clave', FILTER_DEFAULT);

    $usuario = is_string($usuario) ? trim($usuario) : '';
    $clave   = is_string($clave) ? trim($clave) : '';

    if ($usuario !== '' && $clave !== '' && isset($usuarios_base[$usuario])) {
        $datos = $usuarios_base[$usuario];

        if ($clave === $datos['clave']) {
            // Login correcto: preparamos toda la sesión de trabajo.
            session_regenerate_id(true);

            $_SESSION['usuario'] = [
                'nombre' => $datos['nombre'],
                'rol'    => $datos['rol'],
            ];

            // El catálogo se copia a la sesión para que los cambios de stock
            // del administrador persistan mientras dure la sesión.
            $_SESSION['catalogo'] = $catalogo_base;
            $_SESSION['carrito']  = [];

            // Token CSRF: hash sha256 de datos únicos de esta sesión.
            $_SESSION['token'] = hash('sha256', session_id() . microtime(true) . random_int(1, 999999));

            // Cookie con el último usuario (30 días).
            setcookie('ultimo_usuario', $usuario, time() + 60 * 60 * 24 * 30, '/');

            header('Location: catalogo.php');
            exit;
        }
    }

    $error = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - TechStore DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="login-box">
    <h2>Acceso a TechStore DAW</h2>

    <?php if (filter_input(INPUT_GET, 'redirigido')): ?>
        <div class="alerta alerta-error">Haga login para continuar.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alerta alerta-error">Revise usuario y contraseña.</div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" value="<?php echo $usuarioPrevio; ?>" required>

        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" required>

        <button type="submit" class="btn btn-primary" style="width:100%">Entrar</button>
    </form>

    <p class="ayuda">Pruebas: admin / 1234 · usuario / 1234 · editor / 1234</p>
</div>
</body>
</html>
