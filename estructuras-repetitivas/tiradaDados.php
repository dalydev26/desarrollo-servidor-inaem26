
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
$n1=0;
$n2=0;
$n3=0;
$n4=0;
$n5=0;
$n6=0;
$porcentaje1=0;
$porcentaje2=0;
$porcentaje3=0;
$porcentaje4=0;
$porcentaje5=0;
$porcentaje6=0;

$tirada = null;

for ($n=0; $n<1_000_000; $n++){
    $tirada = rand(1,6);
    match($tirada){
        1=>$n1++,
        2=>$n2++,
        3=>$n3++,
        4=>$n4++,
        5=>$n5++,
        6=>$n6++,
    };
}
$porcentaje1 = (($n1/6_000_000)*100)."%";
$porcentaje2 = (($n2/6_000_000)*100)."%";
$porcentaje3 = (($n3/6_000_000)*100)."%";
$porcentaje4 = (($n4/6_000_000)*100)."%";
$porcentaje5 = (($n5/6_000_000)*100)."%";
$porcentaje6 = (($n6/6_000_000)*100)."%";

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
        <h1>El numero 1 ha salido <?=$n1?> veces (<?=printf("%.2f",$porcentaje1)?> )%</h1>
        <h1>El numero 2 ha salido <?=$n2?> veces (<?=printf("%.2f",$porcentaje2)?> )%</h1>
        <h1>El numero 3 ha salido <?=$n3?> veces (<?=printf("%.2f",$porcentaje3)?> )%</h1>
        <h1>El numero 4 ha salido <?=$n4?> veces (<?=printf("%.2f",$porcentaje4)?> )%</h1>
        <h1>El numero 5 ha salido <?=$n5?> veces (<?=printf("%.2f",$porcentaje5)?> )%</h1>
        <h1>El numero 6  ha salido <?=$n6?> veces (<?=printf("%.2f",$porcentaje6)?> )%</h1>
    </section>

</div>

</body>
</html>


