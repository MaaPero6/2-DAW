<?php
/**
 * funciones.php — Librería de funciones propias (UT3).
 * Se incluye con require_once desde las páginas que la necesitan.
 */

/**
 * Calcula el precio con IVA.
 * El segundo parámetro tiene un valor por defecto (parámetro por defecto).
 */
function calcularPrecioConIVA(float $precio, float $iva = 0.21): float
{
    if ($precio < 0) {
        throw new Exception('El precio no puede ser negativo.');
    }
    return round($precio * (1 + $iva), 2);
}

/**
 * Añade o modifica unidades de un producto en el carrito.
 * El primer parámetro se pasa POR REFERENCIA (&), por eso los cambios
 * que hacemos dentro de la función se quedan en el array original.
 * Lanza una excepción si la cantidad no es válida o si no hay stock.
 */
function actualizarCarrito(array &$carrito, string $idProducto, int $cantidad, int $stockMax): void
{
    if ($cantidad <= 0) {
        throw new Exception('La cantidad debe ser mayor que cero.');
    }

    $enCarrito = $carrito[$idProducto] ?? 0;

    if ($enCarrito + $cantidad > $stockMax) {
        throw new Exception(
            'No hay stock suficiente: quedan ' . $stockMax . ' unidades y ya tienes ' . $enCarrito . ' en el carrito.'
        );
    }

    $carrito[$idProducto] = $enCarrito + $cantidad;
}

/**
 * Recorre el carrito, suma los precios con IVA y aplica al total la función
 * que recibe como CALLBACK (por ejemplo, un descuento).
 * Un callback es simplemente una función que se pasa como argumento.
 */
function procesarTotalCarrito(array $carrito, array $catalogo, callable $callbackDescuento): float
{
    $total = 0.0;

    foreach ($carrito as $idProducto => $cantidad) {
        if (!isset($catalogo[$idProducto])) {
            continue;
        }
        $precioConIVA = calcularPrecioConIVA((float) $catalogo[$idProducto]['precio']);
        $total += $precioConIVA * (int) $cantidad;
    }

    return round($callbackDescuento($total), 2);
}

/**
 * Descuento de ejemplo: 5 % a partir de 500 €. Es la función que se pasa
 * como callback a procesarTotalCarrito().
 */
function descuentoPorVolumen(float $total): float
{
    return $total >= 500 ? $total * 0.95 : $total;
}

/**
 * Formatea un número como precio en euros.
 */
function formatoEuros(float $importe): string
{
    return number_format($importe, 2, ',', '.') . ' €';
}

/**
 * Calcula los gastos de envío del carrito.
 *
 * - El cuarto parámetro se pasa POR REFERENCIA (&): la función escribe dentro
 *   de esa variable la tarifa por unidad que ha aplicado, para que la página
 *   pueda mostrar el desglose sin volver a calcularla.
 * - El tercer parámetro tiene valor por defecto ('estandar').
 * - Si el carrito está vacío no hay envío: devuelve 0.0.
 */
function calcularGastosEnvio(array $carrito, float $totalProductos, string $tipoEnvio = 'estandar', float &$tarifaAplicada = 0.0): float
{
    // Sin productos no hay nada que enviar.
    if (empty($carrito)) {
        $tarifaAplicada = 0.0;
        return 0.0;
    }

    // Tarifas por unidad y mínimo de compra para envío gratuito.
    $tarifas  = ['estandar' => 3.50, 'urgente' => 7.00];
    $minimos  = ['estandar' => 400.0, 'urgente' => 800.0];

    // Si llega un tipo desconocido, se usa el estándar.
    if (!isset($tarifas[$tipoEnvio])) {
        $tipoEnvio = 'estandar';
    }

    // Se guarda en la variable por referencia la tarifa que se va a usar.
    $tarifaAplicada = $tarifas[$tipoEnvio];

    // Si se alcanza el mínimo, el envío es gratuito.
    if ($totalProductos >= $minimos[$tipoEnvio]) {
        return 0.0;
    }

    // El coste es la tarifa por unidad multiplicada por las unidades del carrito.
    return round(array_sum($carrito) * $tarifaAplicada, 2);
}
