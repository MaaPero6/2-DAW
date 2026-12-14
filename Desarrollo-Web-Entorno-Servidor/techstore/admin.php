<?php
/**
 * admin.php — Panel de administración: solo para el rol admin.
 */
error_reporting(E_ALL);
session_start();

require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// 1) Protección: sesión activa y rol administrador.
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: catalogo.php');
    exit;
}

$mensaje = '';
$error_msg = '';

// 2) Actualización de stock (POST) con validación y excepción.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProducto = filter_input(INPUT_POST, 'id_producto', FILTER_DEFAULT);
    $nuevoStock = filter_input(INPUT_POST, 'nuevo_stock', FILTER_VALIDATE_INT);

    try {
        if (!is_string($idProducto) || !isset($_SESSION['catalogo'][$idProducto])) {
            throw new Exception('El producto indicado no existe.');
        }
        if ($nuevoStock === false || $nuevoStock === null) {
            throw new Exception('El stock debe ser un número entero.');
        }
        if ($nuevoStock < 0) {
            throw new Exception('El stock no puede ser negativo.');
        }

        $_SESSION['catalogo'][$idProducto]['stock'] = (int) $nuevoStock;
        $mensaje = 'Stock actualizado: ' . $_SESSION['catalogo'][$idProducto]['nombre'] . ' → ' . $nuevoStock . ' uds.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    }
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Panel de Administración - Gestión de Stock</h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo htmlspecialchars($mensaje); ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo htmlspecialchars($error_msg); ?></div><?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Stock Actual</th>
                <th>Actualizar Stock</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($_SESSION['catalogo'] as $id => $prod): ?>
            <tr>
                <td><?php echo htmlspecialchars($id); ?></td>
                <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                <td><?php echo (int) $prod['stock']; ?></td>
                <td>
                    <form method="POST" action="admin.php" style="margin:0; display:flex; gap:.5rem;">
                        <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                        <input type="number" name="nuevo_stock" value="<?php echo (int) $prod['stock']; ?>" min="0" required>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
