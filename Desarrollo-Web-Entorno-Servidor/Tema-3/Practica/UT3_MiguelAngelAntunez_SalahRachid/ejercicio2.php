<?php
/*
 * Práctica guiada UT3 - Ejercicio 2: libreria de funciones, paso por referencia y callbacks
 * Conductor: Salah Rachid
 * Navegante: Miguel Angel Antunez Ruiz
 */
require_once "libreria.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2</title>
    <style>
        body {
            background-color: rgb(240, 240, 240);
            line-height: 2;
        }
    </style>
</head>

<body>

    <h1>Ejercicio 2: facturas y descuentos</h1>

    <?php
        // Array indexado con 5 precios iniciales
        $precios = [100, 250, 50, 80, 120];

        echo "<h2>Precios originales</h2>";
        echo "<pre>";
        print_r($precios);
        echo "</pre>";

        // Llamamos pasando solo el array para que actue el valor por defecto (10 %)
        aplicarDescuento($precios);

        echo "<h2>Precios con descuento (10 % por defecto)</h2>";
        echo "<pre>";
        print_r($precios);
        echo "</pre>";

        echo "<hr>";

        // Probamos procesarFactura() con las dos funciones de IVA (callbacks)
        $importe = 200;
        echo "<h2>Factura de " . $importe . " euros</h2>";
        echo "IVA general (21 %): " . procesarFactura("calcularIvaGeneral", $importe) . " euros<br>";
        echo "IVA reducido (10 %): " . procesarFactura("calcularIvaReducido", $importe) . " euros<br>";
    ?>

    <hr>
    <p><a href="ejercicio1.php">Volver al ejercicio 1</a> | <a href="ejercicio3.php">Ir al ejercicio 3</a></p>

</body>

</html>
