<?php
/**
 * carrito.php — Carrito, gastos de envío y confirmación del pedido con token CSRF.
 */
error_reporting(E_ALL);
session_start();

require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// 1) Protección de sesión.
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

// 1.b) Tipo de envío por defecto: si no existe o no es válido, 'estandar'.
if (!isset($_SESSION['tipo_envio']) || !in_array($_SESSION['tipo_envio'], ['estandar', 'urgente'], true)) {
    $_SESSION['tipo_envio'] = 'estandar';
}

$alerta = '';
$tipo_alerta = 'alerta-ok';

// 2) Acciones del formulario.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = filter_input(INPUT_POST, 'accion', FILTER_DEFAULT);

    if ($accion === 'vaciar') {
        $_SESSION['carrito'] = [];
        $alerta = 'Carrito vaciado.';
    } elseif ($accion === 'eliminar') {
        $idEliminar = filter_input(INPUT_POST, 'id_producto', FILTER_DEFAULT);
        if (is_string($idEliminar) && isset($_SESSION['carrito'][$idEliminar])) {
            unset($_SESSION['carrito'][$idEliminar]);
            $alerta = 'Producto eliminado del carrito.';
        }
    } elseif ($accion === 'envio') {
        // Guardamos el tipo de envío elegido, validando que sea uno de los permitidos.
        $tipoRecibido = filter_input(INPUT_POST, 'tipo_envio', FILTER_DEFAULT);
        $_SESSION['tipo_envio'] = in_array($tipoRecibido, ['estandar', 'urgente'], true)
            ? $tipoRecibido
            : 'estandar';
        $alerta = 'Tipo de envío actualizado.';
    } elseif ($accion === 'confirmar') {
        // Validación del token CSRF: debe existir y coincidir con el de la sesión.
        $tokenRecibido = filter_input(INPUT_POST, 'token', FILTER_DEFAULT);

        if (!is_string($tokenRecibido) || empty($_SESSION['token']) || !hash_equals($_SESSION['token'], $tokenRecibido)) {
            $alerta = 'Token CSRF inválido o ausente. Pedido bloqueado por seguridad.';
            $tipo_alerta = 'alerta-error';
        } elseif (empty($_SESSION['carrito'])) {
            $alerta = 'El carrito está vacío: no hay nada que confirmar.';
            $tipo_alerta = 'alerta-error';
        } else {
            try {
                // Paso 1: comprobar el stock de TODOS los productos antes de tocar nada.
                // Si uno solo falla, lanzamos una excepción y no se descuenta nada.
                foreach ($_SESSION['carrito'] as $id => $cantidad) {
                    if (!isset($_SESSION['catalogo'][$id]) || $_SESSION['catalogo'][$id]['stock'] < $cantidad) {
                        $nombre = $_SESSION['catalogo'][$id]['nombre'] ?? $id;
                        throw new Exception('No hay stock suficiente de: ' . $nombre);
                    }
                }

                // Paso 2: solo si todos tienen stock, se descuenta.
                foreach ($_SESSION['carrito'] as $id => $cantidad) {
                    $_SESSION['catalogo'][$id]['stock'] -= $cantidad;
                }
                $_SESSION['carrito'] = [];
                // El envío vuelve al valor por defecto tras cerrar el pedido.
                $_SESSION['tipo_envio'] = 'estandar';
                // Se renueva el token tras usarlo.
                $_SESSION['token'] = hash('sha256', session_id() . microtime(true) . random_int(1, 999999));
                $alerta = 'Pedido confirmado correctamente. ¡Gracias por tu compra!';
            } catch (Exception $e) {
                // El pedido se aborta: no se descuenta stock ni se vacía el carrito.
                $alerta = $e->getMessage() . '. El pedido no se ha procesado.';
                $tipo_alerta = 'alerta-error';
            }
        }
    }
}

// 3) Cálculo del total de productos con la función que recibe un callback de descuento.
$total = procesarTotalCarrito($_SESSION['carrito'], $_SESSION['catalogo'], 'descuentoPorVolumen');

// 3.b) Gastos de envío y total final.
// $tarifaAplicada se pasa por referencia: la función escribe dentro la tarifa usada.
$tarifaAplicada = 0.0;
$gastosEnvio = calcularGastosEnvio($_SESSION['carrito'], $total, $_SESSION['tipo_envio'], $tarifaAplicada);
$totalFinal = round($total + $gastosEnvio, 2);

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1><?php echo htmlspecialchars($t['resumen']); ?></h1>

    <?php if ($alerta): ?>
        <div class="alerta <?php echo $tipo_alerta; ?>"><?php echo htmlspecialchars($alerta); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th><?php echo htmlspecialchars($t['producto']); ?></th>
                <th><?php echo htmlspecialchars($t['precio_ud']); ?></th>
                <th><?php echo htmlspecialchars($t['cantidad']); ?></th>
                <th><?php echo htmlspecialchars($t['subtotal']); ?></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($_SESSION['carrito'])): ?>
            <tr><td colspan="5"><?php echo htmlspecialchars($t['carrito_vacio']); ?></td></tr>
        <?php else: ?>
            <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>
                <?php
                    $prod = $_SESSION['catalogo'][$id];
                    $precioConIVA = calcularPrecioConIVA((float) $prod['precio']);
                    $subtotal = $precioConIVA * (int) $cantidad;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                    <td><?php echo formatoEuros($precioConIVA); ?></td>
                    <td><?php echo (int) $cantidad; ?></td>
                    <td><?php echo formatoEuros($subtotal); ?></td>
                    <td>
                        <form method="POST" action="carrito.php" style="margin:0">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                            <button type="submit" class="btn btn-danger"><?php echo htmlspecialchars($t['quitar']); ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- Selector de tipo de envío (POST: se guarda en la sesión) -->
    <?php if (!empty($_SESSION['carrito'])): ?>
        <form method="POST" action="carrito.php" class="form-envio">
            <input type="hidden" name="accion" value="envio">
            <label for="tipo_envio"><?php echo htmlspecialchars($t['envio']); ?></label>
            <select name="tipo_envio" id="tipo_envio">
                <option value="estandar" <?php echo $_SESSION['tipo_envio'] === 'estandar' ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($t['estandar']); ?>
                </option>
                <option value="urgente" <?php echo $_SESSION['tipo_envio'] === 'urgente' ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($t['urgente']); ?>
                </option>
            </select>
            <button type="submit" class="btn btn-secundario"><?php echo htmlspecialchars($t['aplicar']); ?></button>
        </form>
    <?php endif; ?>

    <!-- Desglose: total de productos, gastos de envío y total final -->
    <div class="desglose">
        <h3><?php echo htmlspecialchars($t['total']); ?>: <?php echo formatoEuros($total); ?></h3>
        <p>
            <?php echo htmlspecialchars($t['gastos_envio']); ?>:
            <strong><?php echo $gastosEnvio > 0 ? formatoEuros($gastosEnvio) : htmlspecialchars($t['gratis']); ?></strong>
            <?php if ($gastosEnvio > 0): ?>
                <span class="ayuda">(<?php echo formatoEuros($tarifaAplicada); ?> por unidad ·
                    <?php echo htmlspecialchars($_SESSION['tipo_envio']); ?>)</span>
            <?php endif; ?>
        </p>
        <h3><?php echo htmlspecialchars($t['total_final']); ?>: <?php echo formatoEuros($totalFinal); ?></h3>
    </div>
    <p class="ayuda">Se aplica un 5 % de descuento a partir de 500 € (callback <code>descuentoPorVolumen</code>).</p>

    <?php if (!empty($_SESSION['carrito'])): ?>
        <form method="POST" action="carrito.php" style="margin: 0 0 1rem;">
            <input type="hidden" name="accion" value="vaciar">
            <button type="submit" class="btn btn-danger"><?php echo htmlspecialchars($t['vaciar']); ?></button>
        </form>
    <?php endif; ?>

    <!-- Formulario protegido con Token CSRF (UT4) -->
    <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="accion" value="confirmar">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['token']); ?>">
        <button type="submit" class="btn btn-primary"><?php echo htmlspecialchars($t['confirmar']); ?></button>
    </form>
</div>
</body>
</html>