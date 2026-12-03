
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
//IDENTIFICAR LAS VARIABLES Y ASIGNARLES EL VALOR. LEER LOS VALORES DE LOS FORMULARIOS
//REALIZAR LOS CALCULOS
//MOSTRAR LOS RESULTADOS

// Input
$metros=$_POST["metros"]; //cambiar a nombre metros
$unidad=$_POST["unidad"];
$mensaje="";
$conversion=null;

//Process
$conversion = match ($unidad) {

    "cm"=>$metros*100,
    "mm"=>$metros*1000,
    "km"=>$metros/1000,

};
$mensaje = "Convertimos $metros metros a $unidad que son $conversion $unidad";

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
        <h2>Conversión de medidas</h2>
        <p>Dada una cantidad en metros y una unidad de destino (km, cm o mm), utiliza match para realizar la conversión.</p>
        <p>Si la unidad no es válida, se mantendrá el valor en metros.</p>
        <p>Ejemplo: 15 metros con unidad cm → 1500 cm.</p>
    </section>

    <section class="box">
        <h2>Resultado</h2>

        <p>Aquí el resultado</p>
    <!--
        Aquí el resultado o parte de la vista
        Será html y php a veces solo visualizar variables


    -->

        <h1> <?=$mensaje?></h1>
    </section>

</div>

<p>
    <a href="index.html">Volver al index</a>
</p>

</body>
</html>
