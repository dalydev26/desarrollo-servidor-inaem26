<?php


ini_set('display_errors', 1);
error_reporting(E_ALL);

include "funciones.php";

$hora = rand(1, 24);
echo saludar($hora);
$hora = rand(1, 24);
echo saludar($hora);
$hora = rand(1, 24);
echo saludar($hora);
$hora = rand(1, 24);
echo saludar($hora);


$a = rand(1, 5);
$b = rand(1, 5);

echo "<h1>Vaoy a sumar $a y $b</h1>";

$suma = sumar($a, $b);

echo "<h1($a + $b = $suma</h1>";
$a = 1.5;
$b = 8.4;
$suma = sumar($a, $b);
echo "<h1>$a + $b = $suma</h1>";