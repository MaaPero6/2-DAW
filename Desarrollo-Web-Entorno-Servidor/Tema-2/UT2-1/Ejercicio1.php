<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
    <style>
        body{
            background-color:rgb(240, 240, 240);
            line-height: 2;
        }

        button{
            width: 200px;
            height: 30px;
            font-size: 15px;
        }
    </style>
</head>

<body>
    <h1>Ejercicio 1:</h1>

    <?php
        $num = rand_int();
        $tamaño = rand_int(200, 800);

        echo "El numero elegido al azar es: " . $num . " y el tamaño es: " . $tamaño;

        echo "<p font-size: $tamaño>" . $num . "</p>";
    ?>

    <p><a href="index.php">Volver al index</a></p>

</body>

</html>