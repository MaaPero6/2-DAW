# NOTAS.md — Verificación técnica

## 1. ¿En qué línea exacta de `carrito.php` se impide que se descuente stock si un producto ya no tiene unidades?

En **`carrito.php`, línea 62**: `throw new Exception('No hay stock suficiente de: ' . $nombre);`

La comprobación previa está en la **línea 60** (`if (!isset($_SESSION['catalogo'][$id]) || $_SESSION['catalogo'][$id]['stock'] < $cantidad)`), dentro de un bucle que recorre **todo** el carrito. Si cualquier producto falla, la excepción se lanza antes del bucle que descuenta (líneas 67-69) y se captura en el `catch` de la línea 76, de modo que no se resta ninguna unidad ni se vacía el carrito.

## 2. ¿Por qué `calcularGastosEnvio()` usa paso por referencia (`&$tarifaAplicada`) y qué pasaría si se quita el `&`?

Se pasa por referencia porque la función debe **devolver un único valor** (el importe del envío, que es lo que aparece en `return`) y, además, dejar constancia de **qué tarifa por unidad** ha aplicado, para que `carrito.php` pueda mostrar el desglose (`3,50 €/unidad` o `7,00 €/unidad`) sin repetir la lógica de tarifas.

Si se elimina el `&` de la firma, la función trabaja sobre una **copia** de la variable: `$tarifaAplicada` seguiría valiendo `0.0` en `carrito.php` (líneas 90-91) y el desglose mostraría «0,00 € por unidad» aunque se estuvieran cobrando 3,50 € o 7,00 €. El importe total no cambiaría, pero la información mostrada al usuario sería incorrecta. PHP no emite error: el fallo es silencioso, que es justo lo que hace peligroso quitar la referencia.
