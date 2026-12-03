<?php
$numero_secreto= rand(1,100);//Numero que tengo que adivinar
$numero_generado=rand(1,100); // Numero que voy generando
$intentos=0;
$mensaje=""; //Mensaje final a visualizar
$min=1;
$max=100;
//Hay un número máximo de intentos por lo que habré ganado o perdido
$max_intentos = 7;

while(($numero_generado!=$numero_secreto)&& ($intentos < $max_intentos)){
    $intentos++;
    switch(true){
        case $numero_secreto>$numero_generado:
            $min=$numero_generado-1;
            $comparacion="mayor";
            break;
        case $numero_secreto<$numero_generado:
            $max=$numero_generado+1;
            $comparacion="menor";
            break;
        default:
            "igual";
    }
    $numero_generado=rand($min,$max);

    $mensaje=$mensaje."Intento $intentos. El número $numero_generado  es que $comparacion el número secreto <br />";


}

if ($numero_secreto==$numero_generado){
    $mensaje=$mensaje. "<h2>HAS GANADO EN $intentos</h2>";
}else
    $mensaje=$mensaje. "<h2>HAS PERDIDO </h2>";

?>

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