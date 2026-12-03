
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

$ope1 = $_POST['ope1'];
$ope2 = $_POST['ope2'];

$operador=$_POST['operador'];
$resultado = null;
$mensaje = null;


$resultado = match ($operador){
    "+" => $ope1 + $ope2,
    "-" => $ope1 - $ope2,
    "*" => $ope1 * $ope2,
    "/" => $ope2!=0? $ope1/$ope2:"No se puede dividir",
};

$mensaje ="$ope1 $operador $ope2 = $resultado";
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

    --><?=$mensaje?>
    </section>

</div>

</body>
</html>