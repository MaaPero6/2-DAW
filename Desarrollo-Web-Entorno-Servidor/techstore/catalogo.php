<?php
/**
 * catalogo.php — Listado de productos con filtro por categoría.
 * Requiere sesión iniciada.
 */
error_reporting(E_ALL);
session_start();

require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// 1) Protección: sin sesión no se entra.
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

// 2) Cookies: idioma, tema y reset. Se procesan antes de imprimir nada.
$cambios = false;

$lang = filter_input(INPUT_GET, 'lang', FILTER_DEFAULT);
if ($lang === 'es' || $lang === 'en') {
    setcookie('idioma', $lang, time() + 60 * 60 * 24 * 7, '/');
    $_COOKIE['idioma'] = $lang;
    $cambios = true;
}

$temaParam = filter_input(INPUT_GET, 'tema', FILTER_DEFAULT);
if ($temaParam === 'claro' || $temaParam === 'oscuro') {
    setcookie('tema', $temaParam, time() + 60 * 60 * 24 * 7, '/');
    $_COOKIE['tema'] = $temaParam;
    $cambios = true;
}

if (filter_input(INPUT_GET, 'reset_cookies')) {
    // Caducamos las cookies propias y la de visitas.
    foreach (['idioma', 'tema', 'visitas', 'ultimo_usuario'] as $nombre) {
        setcookie($nombre, '', time() - 3600, '/');
        unset($_COOKIE[$nombre]);
    }
    $cambios = true;
}

if ($cambios) {
    // Recargamos para que la URL no arrastre el parámetro (?lang=...).
    header('Location: catalogo.php');
    exit;
}

// 3) Contador de visitas: se lee, se suma y se guarda 7 días.
$visitas = (int) ($_COOKIE['visitas'] ?? 0) + 1;
setcookie('visitas', (string) $visitas, time() + 60 * 60 * 24 * 7, '/');
$_COOKIE['visitas'] = (string) $visitas;

$mensaje   = '';
$error_msg = '';

// 4) Añadir al carrito (POST), con try / catch / finally.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProducto = filter_input(INPUT_POST, 'id_producto', FILTER_DEFAULT);
    $cantidad   = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    try {
        if (!is_string($idProducto) || !isset($_SESSION['catalogo'][$idProducto])) {
            throw new Exception('El producto seleccionado no existe.');
        }
        if ($cantidad === false || $cantidad === null) {
            throw new Exception('La cantidad indicada no es válida.');
        }

        $stock = (int) $_SESSION['catalogo'][$idProducto]['stock'];
        actualizarCarrito($_SESSION['carrito'], $idProducto, (int) $cantidad, $stock);

        $mensaje = 'Añadido al carrito: ' . $_SESSION['catalogo'][$idProducto]['nombre'];
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        // Se ejecute bien o mal, dejamos constancia en el log del servidor.
        error_log('catalogo.php: intento de compra de ' . (string) $idProducto);
    }
}

// 5) Filtro por categoría (solo valores permitidos).
$categorias = ['Todas', 'Procesadores', 'Graficas', 'Perifericos'];
$categoria_filtro = filter_input(INPUT_GET, 'categoria', FILTER_DEFAULT);
if (!in_array($categoria_filtro, $categorias, true)) {
    $categoria_filtro = 'Todas';
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1><?php echo htmlspecialchars($t['titulo_catalogo']); ?></h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo htmlspecialchars($mensaje); ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo htmlspecialchars($error_msg); ?></div><?php endif; ?>

    <form method="GET" action="catalogo.php" style="max-width: 300px;">
        <label for="categoria"><?php echo htmlspecialchars($t['filtrar']); ?>:</label>
        <select name="categoria" id="categoria" onchange="this.form.submit()">
            <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo $cat; ?>" <?php if ($categoria_filtro === $cat) echo 'selected'; ?>>
                    <?php echo $cat === 'Todas' ? htmlspecialchars($t['todas']) : $cat; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit" class="btn btn-primary">Filtrar</button></noscript>
    </form>

    <div class="grid">
        <?php foreach ($_SESSION['catalogo'] as $id => $prod): ?>
            <?php if ($categoria_filtro !== 'Todas' && $prod['categoria'] !== $categoria_filtro) continue; ?>
            <div class="card">
                <div>
                    <span class="badge"><?php echo htmlspecialchars($prod['categoria']); ?></span>
                    <h3><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                    <p><?php echo htmlspecialchars($t['precio_iva']); ?>: <strong><?php echo formatoEuros(calcularPrecioConIVA((float) $prod['precio'])); ?></strong></p>
                    <p><?php echo htmlspecialchars($t['stock']); ?>: <strong><?php echo (int) $prod['stock']; ?></strong> <?php echo htmlspecialchars($t['uds']); ?></p>
                </div>

                <?php if ((int) $prod['stock'] > 0): ?>
                    <form method="POST" action="catalogo.php">
                        <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                        <input type="number" name="cantidad" value="1" min="1" max="<?php echo (int) $prod['stock']; ?>">
                        <button type="submit" class="btn btn-primary" style="width:100%"><?php echo htmlspecialchars($t['anadir']); ?></button>
                    </form>
                <?php else: ?>
                    <p class="agotado"><?php echo htmlspecialchars($t['agotado']); ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
