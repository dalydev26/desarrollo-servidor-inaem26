
<?php

/**
 * CONTROLADOR
 *
 * Aquí escribimos la lógica del ejercicio.
 * Calculamos los resultados y preparamos
 * las variables que utilizará la vista.
 */
// Valores o variables con las que trabajo

$temperatura = rand(10, 35);
$mensaje="";
$color="";

//Operaciones => genrar valores en variables para visualizar
if ($temperatura > 25) {
    $mensaje = "La temperatura supera los 25 °C. Debe encenderse la refrigeración.";
    $color = "red";
} else {
    $mensaje = "La temperatura es adecuada. La refrigeración permanece apagada.";
    $color = "green";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">
</head>
<body>

<div class="container">

    <section class="box">
        <h2>Crea un programa que simule el control automático de refrigeración de una habitación.

            Genera una temperatura aleatoria entre 10 y 35 °C utilizando rand().
            Muestra la temperatura generada en negrita.
            Si la temperatura supera los 25 °C, muestra un mensaje indicando que debe encenderse la refrigeración, en color rojo.
            En caso contrario, muestra un mensaje indicando que la temperatura es adecuada y la refrigeración permanece apagada, en color verde.</h2>
        <p> El enunciado.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
        <!-- 2. PRESENTACIÓN HTML (Visualización) -->
        <p>Temperatura actual de la habitación: <strong><?= $temperatura ?> °C</strong></p>

        <p style="color: <?= $color ?>;">
            <?= $mensaje ?>
        </p>
    </section>

</div>


</body>
</html>

