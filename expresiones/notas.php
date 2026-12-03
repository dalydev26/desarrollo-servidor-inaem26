<?php

//operador de referencia

$nombre="daly";
$alias=&$nombre;

echo "<h1>$alias</h1>";

echo "<h1>-----------------------------------------</h1>";

echo "<h1> oerador nave espacial compara asi: Devuelve -1, 0 o 1 según x sea menor, igual o mayor que $.</h1>";


$a = rand(1, 10);
$b = rand(1, 10);

$resultado = $a <=> $b;

$mensaje = match ($resultado) {
    1 => "El primer número ($a) es mayor que el segundo ($b)",
    -1 => "El segundo número ($b) es mayor que el primero ($a)",
    0 => "Ambos números son iguales ($a)",
};

echo $mensaje;

//operadores logicos

$rtdo=true&&false;
var_export($rtdo);
echo "<h1><hr></h1>";
$rtdo=true AND false;
var_export($rtdo);

