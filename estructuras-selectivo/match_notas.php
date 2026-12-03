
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

$nota=rand(0,10);
$mensaje="";
var_dump($nota);
$mensaje= match ($nota) {
    0,1,2,3,4=>"$nota Suspense",
    5=>"$nota Suficiente",
    6=>"$nota Bien",
    7,8=>"$nota Notable",
    9,10=>"$nota Sobresaliente",


};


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
        echo "<h1> LA NOTA ES: <span style='color: blue'> <?="$mensaje"?> </span> </h1>";
    </section>

</div>

</body>
</html>