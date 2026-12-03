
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

$contador=1;
$lista="";
while($contador<=10){

    $lista= $lista."$contador-";
    $contador++;
}
echo $lista;
echo "<br />";

//Esta función es solo para quitar el ultimo guión porque le estoy diciendo que me coja hasta equis posición
$lista=substr($lista,0,-1);
echo $lista;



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
        <h2>Contar del 1 al 50</h2>
        <h2>Requisitos</h2>
        <p> Utiliza obligatoriamente un bucle while.</p>
            <p>Emplea una variable contador que comience en 1.</p>
        <p>Muestra cada número en una línea diferente.</p>
        <p>Al finalizar, muestra un mensaje indicando que la cuenta ha terminado.</p>
        <p>Ampliación: muestra también cuántos números pares e impares has recorrido.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables
    -->

        <?=$lista?>
    </section>

</div>

</body>
</html>
