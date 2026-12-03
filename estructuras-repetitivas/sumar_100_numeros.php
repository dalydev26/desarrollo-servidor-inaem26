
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

//input varables con las que voy a trabajar
$contador=1; //contador o variable de control del bucle
$suma=0; // acumulador donde guardo el valor
$mensaje="";

//Process
while($contador <= 100){

    $suma= $suma+$contador;
    $mensaje= $mensaje. "accion $contador subtotal $suma <br/>";

    $contador++;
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
        <h2>Realiza un programa PHP que calcule la suma de los primeros 100 números naturales, desde el 1 hasta el 100.</h2>
        <p> Requisitos:</p>
        <p>Utiliza obligatoriamente la estructura while.</p>
        <p>Emplea una variable contador y otra acumuladora.</p>
        <p>Mirar lo que sigue en la web ....</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
        <?=$mensaje?>
    </section>

</div>

</body>
</html>
