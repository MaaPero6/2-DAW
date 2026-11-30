<?php
/*
 * Práctica guiada UT3 - Ejercicio 1: condicionales, bucles y operadores de arrays
 * Conductor: Miguel Angel Antunez Ruiz
 * Navegante: Salah Rachid
 */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
    <style>
        body {
            background-color: rgb(240, 240, 240);
            line-height: 2;
        }
    </style>
</head>

<body>

    <h1>Ejercicio 1: inventario de almacenes</h1>

    <?php
        // 1. Dos arrays asociativos de inventario (codigo de producto => unidades)
        // Comparten el producto "P01" con distinta cantidad y tienen otros codigos diferentes
        $almacen1 = ["P01" => 10, "P02" => 3, "P03" => 20];
        $almacen2 = ["P01" => 12, "P04" => 8, "P05" => 0];

        echo "<h2>Almacenes</h2>";
        echo "<pre>";
        echo "Almacen 1:\n";
        print_r($almacen1);
        echo "Almacen 2:\n";
        print_r($almacen2);
        echo "</pre>";

        echo "<hr>";

        // 2. Comprobar si los dos almacenes son iguales (==) o identicos (===)
        echo "<h2>Comparacion de almacenes</h2>";

        if ($almacen1 == $almacen2) {
            echo "Los dos almacenes son IGUALES (==).<br>";
        } else {
            echo "Los dos almacenes NO son iguales (==).<br>";
        }

        if ($almacen1 === $almacen2) {
            echo "Los dos almacenes son IDENTICOS (===).<br>";
        } else {
            echo "Los dos almacenes NO son identicos (===).<br>";
        }

        echo "<hr>";

        // 3. Unimos los dos almacenes en uno tercero con el operador +
        // (en las claves repetidas se conserva el valor del primer array)
        $stockTotal = $almacen1 + $almacen2;

        echo "<h2>Stock total</h2>";
        echo "<pre>";
        print_r($stockTotal);
        echo "</pre>";

        echo "<hr>";

        // 4. Recorremos $stockTotal extrayendo clave y valor
        echo "<h2>Estado del stock</h2>";
        foreach ($stockTotal as $codigo => $unidades) {

            // Si no hay unidades, saltamos esta iteracion
            if ($unidades == 0) {
                continue;
            }

            if ($unidades < 5) {
                $estado = "Stock critico (reponer urgente)";
            } elseif ($unidades <= 15) {
                $estado = "Stock normal";
            } else {
                $estado = "Exceso de stock";
            }

            echo "Producto " . $codigo . " (" . $unidades . " uds): " . $estado . "<br>";
        }
    ?>

    <hr>
    <p><a href="ejercicio2.php">Ir al ejercicio 2</a></p>

</body>

</html>
