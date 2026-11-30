<?php
// 1. Si llega ?revocar=1 por GET, forzamos la expiración de la cookie y redirigimos
if (isset($_GET['revocar']) && $_GET['revocar'] == 1) {
    setcookie('cookies_aceptadas', '', time() - 3600, '/');
    header('Location: politica_cookies.php');
    exit;
}

// 2. Si se envía el formulario por POST, creamos la cookie según la opción elegida
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['aceptar'])) {
        setcookie('cookies_aceptadas', 'si', time() + (30 * 24 * 60 * 60), '/');
        header('Location: politica_cookies.php');
        exit;
    } elseif (isset($_POST['rechazar'])) {
        setcookie('cookies_aceptadas', 'no', time() + (24 * 60 * 60), '/');
        header('Location: politica_cookies.php');
        exit;
    }
}

// 3. Comprobamos la decisión guardada en la cookie de consentimiento
$decision = isset($_COOKIE['cookies_aceptadas']) ? $_COOKIE['cookies_aceptadas'] : '';
$aceptadas = ($decision === 'si');
$rechazadas = ($decision === 'no');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de consentimiento de cookies</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            line-height: 1.6;
            padding: 40px 20px 120px 20px;
        }
        .contenedor {
            max-width: 720px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 32px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
        }
        h1 {
            color: #0f4c81;
            margin-bottom: 12px;
            font-size: 1.6rem;
        }
        p {
            margin-bottom: 16px;
        }
        .estado-consentimiento {
            margin-top: 24px;
            padding: 14px 18px;
            background-color: #ecfdf5;
            border-left: 4px solid #10b981;
            color: #065f46;
            font-size: 0.95rem;
        }
        .estado-consentimiento a {
            color: #047857;
            font-weight: 600;
            margin-left: 8px;
        }
        .estado-consentimiento.rechazado {
            background-color: #fef2f2;
            border-left-color: #ef4444;
            color: #991b1b;
        }
        .estado-consentimiento.rechazado a {
            color: #b91c1c;
        }
        /* Banner fijo en la parte inferior */
        .banner-cookies {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #0f172a;
            color: #f8fafc;
            padding: 18px 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            border-top: 3px solid #38bdf8;
        }
        .banner-cookies p {
            margin: 0;
            font-size: 0.95rem;
        }
        .btn-aceptar {
            background-color: #0284c7;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-aceptar:hover {
            background-color: #0369a1;
        }
        .btn-rechazar {
            background-color: #475569;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-rechazar:hover {
            background-color: #334155;
        }
        .banner-cookies form {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>

    <main class="contenedor">
        <h1>Bienvenido a nuestro portal web</h1>
        <p>Este es el contenido principal de la página. Si es tu primera visita, verás un aviso en la parte inferior solicitando tu consentimiento para el uso de cookies.</p>

        <?php if ($aceptadas || $rechazadas): ?>
            <div class="estado-consentimiento<?php echo $rechazadas ? ' rechazado' : ''; ?>">
                <?php if ($aceptadas): ?>
                    Has aceptado la política de cookies.
                <?php else: ?>
                    Has rechazado las cookies.
                <?php endif; ?>
                <a href="politica_cookies.php?revocar=1">Revocar consentimiento</a>
            </div>
        <?php endif; ?>
    </main>

    <?php if (!$aceptadas && !$rechazadas): ?>
        <aside class="banner-cookies">
            <p>Esta web utiliza cookies propias para mejorar tu experiencia de navegación.</p>
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <button type="submit" name="aceptar" class="btn-aceptar">Aceptar</button>
                <button type="submit" name="rechazar" class="btn-rechazar">Rechazar</button>
            </form>
        </aside>
    <?php endif; ?>

</body>
</html>