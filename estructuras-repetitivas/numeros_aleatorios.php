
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

$numero=null;
$numeros_generados=1;

while($numero!=13){

    $numero=rand(1,20);
    $numeros_generados++;
}


do{
    $numero=rand(1,20);
    $numeros_generados++;
}while($numero!=13);

echo "<h1> el trece lo he generado a la $numeros_generados hasta obtener el 13</h1>";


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
    </section>

</div>

</body>
</html>
