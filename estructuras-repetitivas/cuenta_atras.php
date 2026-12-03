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
//Declaro las variables
$contador=20;
$mensaje="";
$velocidad = 0.1; //Para controlar la velocidad de aparación de los números
$tiempo=0; //Tiempo que voy a asignar como dealay en aparerece a cada elemenot
//el primero 0,3 el segundo 0.3//0.6,0.9, ...

while($contador >= 0){
    $color = $contador%2===0? "green":"red";
    $tiempo +=$velocidad;
    $mensaje = $mensaje."<div class='numero' style='color:$color;animation-delay:{$tiempo}s '>
$contador</div>";
    $contador--;

}
$tiempo+=1;
$mensaje = $mensaje ."<div class='numero' style='animation-delay:{$tiempo}s '>🚀Despegue</div>";




?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio PHP</title>
    <link rel="stylesheet" href="/servidor/css/style.css">

    <style>
        .numero {
            opacity: 0;
            animation: aparecer 0.3s forwards;
        }

        @keyframes aparecer {
            to { opacity: 1; }
        }
    </style>
</head>
<body>

<div class="container">

    <section class="box">
        <h2>Enunciado</h2>
        <p>El enunciado.</p>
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



