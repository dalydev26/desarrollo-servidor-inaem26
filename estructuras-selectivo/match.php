<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

//dado un numero del -3 al 3 decir si es negtivo positivo o cero

$numero=rand(-3,3);

$mensaje="";


    //primero resolvemos con switch

switch ($numero) {
    case -3:
    case -2:
    case -1:
        $mensaje="$numero es negativo";
        break;

    case 0:
        $mensaje="$numero es cero";
        break;

    case 1;
    case 2:
    case 3:
        $mensaje="$numero es positivo";


};


echo "<h1> CON SWITCH <span style='color: red'> $mensaje </span> </h1>";

//EL MISMO EJERCICIO CON MATCH

$mensaje= match ($numero) {
    1,2,3=>"$numero es positivo",
    -1,-2,-3=>"$numero es negativo",
    0=>"$numero es cero",

};

echo "<h1>SWITCH con numeros <span style='color: green'> $mensaje </span> </h1>";

//trabajmos match con expresiones

//al usar true le decimos que busque entre las ramas donde la expresion sea true

$mensaje= match (true) {
    $numero>0=>"$numero es positivo",
    $numero<0=>"$numero es negativo",
    $numero==0=>" es cero",

};

echo "<h1> SWITCH con valores booleanos <span style='color: deeppink'> $mensaje </span> </h1>";






?>
