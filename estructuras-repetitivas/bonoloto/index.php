
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */
$n1 = rand(1, 50);

do {
    $n2 = rand(1, 50);
} while ($n2 == $n1);

do {
    $n3 = rand(1, 50);
} while ($n3 == $n1 || $n3 == $n2);

do {
    $n4 = rand(1, 50);
} while ($n4 == $n1 || $n4 == $n2 || $n4 == $n3);

do {
    $n5 = rand(1, 50);
} while ($n5 == $n1 || $n5 == $n2 || $n5 == $n3 || $n5 == $n4);


?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p> El enunciado.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
        <span class="bonoloto"> <?=$n1?> </span>
        <span class="bonoloto"> <?=$n2?> </span>
        <span class="bonoloto"> <?=$n3?> </span>
        <span class="bonoloto"> <?=$n4?> </span>
        <span class="bonoloto"> <?=$n5?> </span>
    </section>

</div>

</body>
</html>
