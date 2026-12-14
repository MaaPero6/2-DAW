<?php
/**
 * cabecera.php — Parte superior común a todas las páginas internas.
 * Lee las cookies de idioma, tema y visitas y pinta la navegación.
 * No debe llamar a session_start(): ya lo hace la página que lo incluye.
 */

// Idioma: solo se aceptan 'es' o 'en'; cualquier otra cosa cae al castellano.
$idioma = ($_COOKIE['idioma'] ?? 'es') === 'en' ? 'en' : 'es';

// Tema: 'claro' u 'oscuro'; por defecto claro.
$tema = ($_COOKIE['tema'] ?? 'claro') === 'oscuro' ? 'oscuro' : 'claro';

// Contador de visitas: se fuerza a entero con un casting (int).
$visitas = (int) ($_COOKIE['visitas'] ?? 1);

// Textos del idioma activo.
$t = $textos[$idioma];

// Página actual, para que los enlaces de idioma/tema no salgan de ella.
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechStore DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="<?php echo $tema; ?>">
<header>
    <div>
        <strong>TechStore DAW</strong> |
        <span><?php echo htmlspecialchars($t['bienvenida']); ?>:
            <strong><?php echo htmlspecialchars($_SESSION['usuario']['nombre'] ?? 'Invitado'); ?></strong>
        </span>
        <span class="badge"><?php echo htmlspecialchars($_SESSION['usuario']['rol'] ?? ''); ?></span>
        <small>(<?php echo htmlspecialchars($t['visitas']); ?>: <?php echo $visitas; ?>)</small>
    </div>

    <nav>
        <!-- Enlaces que cambian las cookies por GET (se procesan en catalogo.php) -->
        <a href="<?php echo $paginaActual; ?>?lang=es" title="Castellano">ES</a>
        <a href="<?php echo $paginaActual; ?>?lang=en" title="English">EN</a>
        <a href="<?php echo $paginaActual; ?>?tema=claro" title="Tema claro">☀️</a>
        <a href="<?php echo $paginaActual; ?>?tema=oscuro" title="Tema oscuro">🌙</a>
        <a href="<?php echo $paginaActual; ?>?reset_cookies=1"><?php echo htmlspecialchars($t['reset']); ?></a>
        |
        <a href="catalogo.php"><?php echo htmlspecialchars($t['catalogo']); ?></a>
        <a href="carrito.php"><?php echo htmlspecialchars($t['carrito']); ?>
            (<?php echo isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0; ?>)</a>

        <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
            <a href="admin.php"><?php echo htmlspecialchars($t['admin']); ?></a>
        <?php endif; ?>

        <a href="logout.php" class="btn-danger"><?php echo htmlspecialchars($t['salir']); ?></a>
    </nav>
</header>
