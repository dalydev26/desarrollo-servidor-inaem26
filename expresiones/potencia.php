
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

$potencias="";
$multiplo_5="";

for($n=0;$n<20;$n++){
    $resultado=2**$n;
    $potencias.="<li>2<sup>$n</sup>=$resultado</li>";
}

//Multiplo de 5 comprendidos entre 1 al 100
for($i=1;$i<=100;$i++){
    if($i%5===0){
        $multiplo_5.="$i-";
    }

}
$multiplo_5=substr($multiplo_5,0,-1);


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
        <h2>Las primeras potencias</h2>
        <ul>
            <?=$potencias?>
        </ul>

        <h2>Múltiplos de 5 entre 1 al 100</h2>

        <p><?=$multiplo_5?></p>
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables

    -->
    </section>

</div>

</body>
</html>
