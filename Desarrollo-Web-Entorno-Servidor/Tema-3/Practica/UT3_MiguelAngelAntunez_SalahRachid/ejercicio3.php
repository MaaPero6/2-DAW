<?php
/*
 * Práctica guiada UT3 - Ejercicio 3: control de excepciones (try / catch / finally)
 * Conductor: Miguel Angel Antunez Ruiz
 * Navegante: Salah Rachid
 */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
    <style>
        body {
            background-color: rgb(240, 240, 240);
            line-height: 2;
        }
    </style>
</head>

<body>

    <h1>Ejercicio 3: validacion de registro por edad</h1>

    <?php
        // Funcion que valida la edad para el registro
        function validarEdadRegistro($edad) {

            // Si esta vacia o no es numerica, lanzamos la primera excepcion
            if (empty($edad) || !is_numeric($edad)) {
                throw new Exception("Error: el dato introducido no es un valor numérico válido.");
            }

            // Si es menor de edad, lanzamos la segunda excepcion
            if ($edad < 18) {
                throw new Exception("Error: debes ser mayor de edad para completar el registro.");
            }

            // Si supera las dos validaciones
            return true;
        }

        // Array de pruebas con distintos escenarios
        $casosPrueba = [25, 15, "abc", "", 40];

        // Recorremos los casos probando la validacion
        foreach ($casosPrueba as $edad) {
            try {
                validarEdadRegistro($edad);
                echo "Edad [" . $edad . "] válida: registro permitido.<br>";
            } catch (Exception $e) {
                echo $e->getMessage() . "<br>";
            } finally {
                echo "<em>Comprobación finalizada</em><br><br>";
            }
        }
    ?>

    <hr>
    <p><a href="ejercicio2.php">Volver al ejercicio 2</a> | <a href="ejercicio4.php">Ir al ejercicio 4</a></p>

</body>

</html>
