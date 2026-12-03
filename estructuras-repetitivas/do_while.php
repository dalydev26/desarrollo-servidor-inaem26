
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

$dado=null; //numero del valor del dado que quiero obtener
$numero_tiradas=0; // numero de tiradas
$tirada=null;
$mensaje="";

$dado=rand(1,6);
do{
    $tirada=rand(1,6);
    $numero_tiradas++;
}while($tirada!=$dado);
    
    $mensaje="he tirado $numero_tiradas veces para obtener el $dado";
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
        <img src="img-dados/dado_<?=$dado?>.png" alt="">
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
        
        <?=$mensaje?>
    </section>

</div>

</body>
</html>



?>
