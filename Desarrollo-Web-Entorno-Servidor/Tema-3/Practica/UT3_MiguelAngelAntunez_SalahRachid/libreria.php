<?php
/*
 * Práctica guiada UT3 - Ejercicio 2: libreria de funciones
 * Conductor: Salah Rachid
 * Navegante: Miguel Angel Antunez Ruiz
 *
 * En este fichero solo se programan las funciones de la libreria.
 */

// Recibe un array de precios por referencia y aplica el descuento a cada precio
function aplicarDescuento(&$precios, $porcentaje = 10) {
    foreach ($precios as &$precio) {
        $precio = $precio - ($precio * $porcentaje / 100);
    }
    unset($precio); // Rompemos la referencia del ultimo elemento
}

// Devuelve el importe incrementado en un 21 %
function calcularIvaGeneral($importe) {
    return $importe * 1.21;
}

// Devuelve el importe incrementado en un 10 %
function calcularIvaReducido($importe) {
    return $importe * 1.10;
}

// Recibe el nombre de una funcion (callback) y un importe, y ejecuta dicha funcion
function procesarFactura($funcionIva, $importe) {
    return $funcionIva($importe);
}
