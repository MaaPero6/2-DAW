<?php
/*
 * Práctica guiada UT3 - Ejercicio 4: formulario y procesamiento seguro en un solo fichero
 * Conductor: Salah Rachid
 * Navegante: Miguel Angel Antunez Ruiz
 */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4</title>
    <style>
        body {
            background-color: rgb(240, 240, 240);
            line-height: 2;
        }

        button {
            width: 200px;
            height: 30px;
            font-size: 15px;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

    <h1>Ejercicio 4: Cálculo de nota media</h1>

    <?php
        // Variables que conservan lo que escribio el usuario (persistencia)
        $nombre = "";
        $nota1 = "";
        $nota2 = "";
        $error = "";
        $resultado = "";

        // 2. Comprobamos si el formulario ha sido enviado
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // 3. Recogemos los campos con filter_input (sin acceder a $_POST directamente)
            $nombre = trim(filter_input(INPUT_POST, "nombre") ?? "");
            $nota1 = trim(filter_input(INPUT_POST, "nota1") ?? "");
            $nota2 = trim(filter_input(INPUT_POST, "nota2") ?? "");

            // 4. Validaciones
            if (empty($nombre) || empty($nota1) || empty($nota2)) {
                $error = "Aviso: todos los campos son obligatorios.";
            } elseif (!is_numeric($nota1) || !is_numeric($nota2)) {
                $error = "Aviso: las notas deben ser valores numéricos.";
            } elseif ($nota1 < 0 || $nota1 > 10 || $nota2 < 0 || $nota2 > 10) {
                $error = "Aviso: las notas deben estar comprendidas entre 0 y 10.";
            } else {
                // Datos correctos: calculamos la media aritmetica
                $media = ($nota1 + $nota2) / 2;

                if ($media < 5) {
                    $calificacion = "suspenso";
                } elseif ($media < 7) {
                    $calificacion = "aprobado";
                } elseif ($media < 9) {
                    $calificacion = "notable";
                } else {
                    $calificacion = "sobresaliente";
                }

                $resultado = "El alumno <strong>" . htmlspecialchars($nombre) . "</strong> tiene una nota media de <strong>" . number_format($media, 2) . "</strong>: " . $calificacion . ".";
            }
        }
    ?>

    <?php if (!empty($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if (!empty($resultado)): ?>
        <p><?php echo $resultado; ?></p>
    <?php endif; ?>

    <!-- 1. Formulario que se envia a si mismo -->
    <h2>Cálculo de nota media</h2>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="nombre">Nombre del alumno:</label>
        <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($nombre); ?>"><br><br>

        <label for="nota1">Nota 1:</label>
        <input type="text" name="nota1" id="nota1" value="<?php echo htmlspecialchars($nota1); ?>"><br><br>

        <label for="nota2">Nota 2:</label>
        <input type="text" name="nota2" id="nota2" value="<?php echo htmlspecialchars($nota2); ?>"><br><br>

        <button type="submit">Calcular media</button>
    </form>

    <hr>
    <p><a href="ejercicio3.php">Volver al ejercicio 3</a></p>

</body>

</html>
